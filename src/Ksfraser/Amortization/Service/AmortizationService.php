<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Service;

use Ksfraser\Amortization\Calculator\ScheduleCalculator;
use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Exception\CalculationException;
use Ksfraser\Amortization\Exception\InvalidLoanDataException;
use Ksfraser\Amortization\Exception\LoanNotFoundException;
use Ksfraser\Amortization\Repository\LoanRepositoryInterface;

/**
 * AmortizationService — core business logic for the loan register.
 *
 * Responsibilities:
 *   - Validate and register a new loan (start date, rate, principal, term,
 *     contracted payment)
 *   - Calculate the amortization schedule
 *   - Record loan events (extra payment, skip, double payment, annual lump sum)
 *     and recalculate the affected schedule
 *
 * Platform persistence and GL posting are delegated to injected collaborators
 * (LoanRepositoryInterface, GlPosterInterface, RecurrentJournalService) so this
 * class stays framework-agnostic and unit-testable.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-001 (loan register)
 * @BABOK Related: FR-AM-002 (schedule calculation)
 * @BABOK Related: FR-AM-003 (GL journal entries)
 * @BABOK Related: FR-AM-004 (void and re-post on schedule change)
 */
class AmortizationService
{
    /** @var LoanRepositoryInterface */
    private $loanRepository;
    /** @var ScheduleCalculator */
    private $scheduleCalculator;
    /** @var GlPosterInterface|null */
    private $glPoster;
    /** @var RecurrentJournalService|null */
    private $recurrentJournalService;

    /**
     * @param LoanRepositoryInterface    $loanRepository
     * @param ScheduleCalculator         $scheduleCalculator
     * @param GlPosterInterface|null     $glPoster
     * @param RecurrentJournalService|null $recurrentJournalService
     */
    public function __construct(
        LoanRepositoryInterface $loanRepository,
        ScheduleCalculator $scheduleCalculator = null,
        GlPosterInterface $glPoster = null,
        RecurrentJournalService $recurrentJournalService = null
    ) {
        $this->loanRepository = $loanRepository;
        $this->scheduleCalculator = $scheduleCalculator ?: new ScheduleCalculator();
        $this->glPoster = $glPoster;
        $this->recurrentJournalService = $recurrentJournalService;
    }

    /**
     * @return LoanRepositoryInterface
     */
    public function getLoanRepository(): LoanRepositoryInterface
    {
        return $this->loanRepository;
    }

    /**
     * Register a new loan, calculate its schedule, and emit GL entries.
     *
     * @param array $input {
     *     @var string borrowerName
     *     @var string borrowerType
     *     @var string startDate      YYYY-MM-DD
     *     @var float interestRate    annual %
     *     @var float principal
     *     @var int   termYears
     *     @var int   paymentsPerYear
     *     @var float|null contractedPayment
     * }
     * @return int new loan id
     * @throws InvalidLoanDataException
     * @throws CalculationException
     */
    public function originateLoan(array $input): int
    {
        $loan = new LoanDto([
            'borrowerName'     => $input['borrowerName'] ?? '',
            'borrowerType'     => $input['borrowerType'] ?? 'other',
            'startDate'        => $input['startDate'] ?? '',
            'interestRate'     => (float)($input['interestRate'] ?? 0.0),
            'principal'        => (float)($input['principal'] ?? 0.0),
            'termYears'        => (int)($input['termYears'] ?? 0),
            'paymentsPerYear'  => (int)($input['paymentsPerYear'] ?? 12),
            'contractedPayment'=> isset($input['contractedPayment']) ? (float)$input['contractedPayment'] : null,
            'status'           => 'active',
        ]);

        $this->validateLoan($loan);

        $loan->numberOfPayments = $loan->termYears * $loan->paymentsPerYear;
        $loan->regularPayment   = $this->scheduleCalculator->calculate($loan)[0]->paymentAmount;

        $loanId = $this->loanRepository->insert($loan);

        $entries = $this->scheduleCalculator->calculate($loan);
        $this->loanRepository->insertSchedule($loanId, $entries);

        if ($this->glPoster !== null) {
            $this->glPoster->postLoanOrigination($loanId, $loan, $entries);
        }

        return $loanId;
    }

    /**
     * Fetch a loan with its schedule.
     *
     * @return array ['loan' => LoanDto, 'schedule' => ScheduleEntryDto[]]
     * @throws LoanNotFoundException
     */
    public function getLoanWithSchedule(int $id): array
    {
        $loan = $this->loanRepository->findById($id);
        $schedule = $this->loanRepository->findSchedule($id);
        return ['loan' => $loan, 'schedule' => $schedule];
    }

    /**
     * List all loans.
     *
     * @return LoanDto[]
     */
    public function listLoans(array $filters = []): array
    {
        return $this->loanRepository->findAll($filters);
    }

    /**
     * Record an extra (principal-only) payment and recalculate the schedule.
     *
     * Future unposted journal entries are voided and regenerated.
     *
     * @param int    $loanId
     * @param string $eventDate YYYY-MM-DD
     * @param float  $amount
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    public function recordExtraPayment(int $loanId, string $eventDate, float $amount, string $notes = ''): void
    {
        $this->applyEvent($loanId, $eventDate, $amount, 'extra', $notes);
    }

    /**
     * Record a skipped (deferred) payment and recalculate the schedule.
     *
     * The skipped amount is added back to the balance; future entries are
     * voided and regenerated.
     *
     * @param int    $loanId
     * @param string $eventDate YYYY-MM-DD
     * @param float  $amount
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    public function recordSkipPayment(int $loanId, string $eventDate, float $amount, string $notes = ''): void
    {
        $this->applyEvent($loanId, $eventDate, $amount, 'skip', $notes);
    }

    /**
     * Record a double payment (two scheduled payments at once).
     *
     * Treated as an extra payment equal to one regular payment.
     *
     * @param int    $loanId
     * @param string $eventDate YYYY-MM-DD
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    public function recordDoublePayment(int $loanId, string $eventDate, string $notes = ''): void
    {
        $loan = $this->loanRepository->findById($loanId);
        $this->applyEvent($loanId, $eventDate, (float)$loan->regularPayment, 'extra', $notes . ' (double payment)');
    }

    /**
     * Record an annual lump-sum payment.
     *
     * Treated as an extra payment; recurs annually if desired.
     *
     * @param int    $loanId
     * @param string $eventDate YYYY-MM-DD
     * @param float  $amount
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    public function recordLumpSumPayment(int $loanId, string $eventDate, float $amount, string $notes = ''): void
    {
        $this->applyEvent($loanId, $eventDate, $amount, 'extra', $notes . ' (lump sum)');
    }

    /**
     * Record a variable interest rate change effective on a date.
     *
     * All future schedule rows from the effective date forward are recalculated
     * using the new rate (and any subsequent rate changes). Past entries are
     * left as-is. Future journal entries are voided and re-posted.
     *
     * @param int    $loanId
     * @param string $effectiveDate YYYY-MM-DD
     * @param float  $interestRate Annual interest rate %
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    public function recordRateChange(int $loanId, string $effectiveDate, float $interestRate, string $notes = ''): void
    {
        if ($interestRate < 0.0) {
            throw new InvalidLoanDataException('interestRate cannot be negative');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveDate)) {
            throw new InvalidLoanDataException('effectiveDate must be YYYY-MM-DD');
        }

        $result = $this->loanRepository->findSchedule($loanId);
        $loan = $this->loanRepository->findById($loanId);

        $existingSchedule = [];
        foreach ($result as $row) {
            $existingSchedule[] = $row;
        }

        // Persist the rate change.
        $rate = new \Ksfraser\Amortization\Dto\LoanRateDto([
            'loanId'        => $loanId,
            'effectiveDate' => $effectiveDate,
            'interestRate'  => $interestRate,
            'rateType'      => 'variable',
            'notes'         => $notes,
        ]);
        $this->loanRepository->insertLoanRate($loanId, $rate);

        // Recalculate the schedule from the effective date forward, applying
        // the cumulative effect of all rate changes and payment events.
        $recalculated = $this->recalculateScheduleWithRates($loan, $existingSchedule, $effectiveDate);
        $this->loanRepository->replaceScheduleAfter($loanId, $effectiveDate, $recalculated);

        // Void future unposted JEs and repost from the recalculated schedule.
        if ($this->recurrentJournalService !== null) {
            $template = new \Ksfraser\Amortization\Dto\RecurrentJournalTemplateDto([
                'loanId'                => $loanId,
                'loanLiabilityAccount'  => '',
                'interestExpenseAccount'=> '',
                'cashBankAccount'       => '',
                'startDate'             => $loan->startDate,
                'status'                => 'active',
            ]);
            $this->recurrentJournalService->voidAndRepostFuture($loanId, $template, $effectiveDate);
        }
    }

    /**
     * Apply a loan event: persist it, recalculate the schedule from the event
     * date forward, and void-and-repost future journal entries.
     *
     * @param int    $loanId
     * @param string $eventDate
     * @param float  $amount
     * @param string $eventType  'extra' | 'skip'
     * @param string $notes
     * @return void
     * @throws InvalidLoanDataException
     * @throws LoanNotFoundException
     * @throws CalculationException
     */
    private function applyEvent(int $loanId, string $eventDate, float $amount, string $eventType, string $notes): void
    {
        if ($amount <= 0.0) {
            throw new InvalidLoanDataException('Event amount must be greater than 0');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
            throw new InvalidLoanDataException('eventDate must be YYYY-MM-DD');
        }

        // Fetch the loan and its existing schedule (to derive the base balance).
        $result = $this->loanRepository->findSchedule($loanId);
        $loan = $this->loanRepository->findById($loanId);

        $existingSchedule = [];
        foreach ($result as $row) {
            $existingSchedule[] = $row;
        }

        // Persist the event.
        $event = new \Ksfraser\Amortization\Dto\LoanEventDto([
            'loanId'    => $loanId,
            'eventType' => $eventType,
            'eventDate' => $eventDate,
            'amount'    => $amount,
            'notes'     => $notes,
        ]);
        $this->loanRepository->insertLoanEvent($loanId, $event);

        // Recalculate the schedule from the event date forward using the
        // cumulative effect of all events.
        $recalculated = $this->recalculateSchedule($loan, $existingSchedule, $eventDate);
        $this->loanRepository->replaceScheduleAfter($loanId, $eventDate, $recalculated);

        // Void future unposted JEs and repost from the recalculated schedule.
        if ($this->recurrentJournalService !== null) {
            // Build a default template from the loan's stored GL mapping if any;
            // otherwise the poster must supply accounts. We pass a minimal
            // template; the FA adapter should pre-configure real accounts.
            $template = new \Ksfraser\Amortization\Dto\RecurrentJournalTemplateDto([
                'loanId'                => $loanId,
                'loanLiabilityAccount'  => '',
                'interestExpenseAccount'=> '',
                'cashBankAccount'       => '',
                'startDate'             => $loan->startDate,
                'status'                => 'active',
            ]);
            $this->recurrentJournalService->voidAndRepostFuture($loanId, $template, $eventDate);
        }
    }

    /**
     * Recalculate the schedule from $eventDate forward, applying all events on
     * or before that date.
     *
     * @param LoanDto                       $loan
     * @param ScheduleEntryDto[]            $existingSchedule
     * @param string                        $eventDate
     * @return ScheduleEntryDto[]
     * @throws InvalidLoanDataException
     * @throws CalculationException
     */
    private function recalculateSchedule(LoanDto $loan, array $existingSchedule, string $eventDate): array
    {
        $periodsPerYear = $loan->paymentsPerYear;
        $n = $loan->numberOfPayments;
        $rate = $loan->interestRate;
        $payment = $loan->contractedPayment !== null
            ? round((float)$loan->contractedPayment, 2)
            : $this->scheduleCalculator->calculate($loan->principal, $rate, 'monthly', $n);

        // Find the base row just before the event date.
        $baseRow = null;
        foreach ($existingSchedule as $row) {
            if ($row->paymentDate <= $eventDate) {
                $baseRow = $row;
            } else {
                break;
            }
        }

        $dtFrom = new \DateTime($eventDate);

        if ($baseRow === null) {
            // Event before first payment: adjust from the original principal.
            $balance = $loan->principal;
            $nextDate = new \DateTime($loan->startDate);
            $startNumber = 1;
        } else {
            $balance = (float)$baseRow->endingBalance;
            $nextDate = (new \DateTime($baseRow->paymentDate))
                ->modify('+' . (int)round(365.0 / $periodsPerYear) . ' days');
            $startNumber = (int)$baseRow->paymentNumber + 1;
        }

        // Apply cumulative events on/before eventDate.
        $events = $this->loanRepository->getLoanEvents($loan->id);
        foreach ($events as $event) {
            if (!isset($event['event_date']) || $event['event_date'] > $eventDate) {
                continue;
            }
            $amt = (float)($event['amount'] ?? 0.0);
            if ($event['event_type'] === 'extra') {
                $balance -= $amt;
            } elseif ($event['event_type'] === 'skip') {
                $balance += $amt;
            }
        }
        $balance = round(max(0.0, $balance), 2);

        if ($balance <= 0.0) {
            return [];
        }

        $periodicRate = ($rate / 100.0) / $periodsPerYear;
        $daysPerPeriod = (int)round(365.0 / $periodsPerYear);
        $remaining = $n - ($startNumber - 1);
        $remaining = max(1, $remaining);

        $payment = $this->scheduleCalculator->calculate($balance, $rate, 'monthly', $remaining);

        $out = [];
        $currentDate = $nextDate;
        for ($i = $startNumber; $i <= $n; $i++) {
            $interest = round($balance * $periodicRate, 2);
            $isLast = ($i === $n);
            if ($isLast) {
                $principal = $balance;
                $interest = round(max(0.0, $payment - $principal), 2);
                $payment = round($principal + $interest, 2);
            } else {
                $principal = round($payment - $interest, 2);
            }
            $newBalance = round(max(0.0, $balance - $principal), 2);

            $out[] = new ScheduleEntryDto([
                'paymentNumber'  => $i,
                'paymentDate'    => $currentDate->format('Y-m-d'),
                'beginningBalance'=> round($balance, 2),
                'paymentAmount'  => round($payment, 2),
                'principalPayment'=> round($principal, 2),
                'interestPayment' => $interest,
                'endingBalance'  => $newBalance,
                'postedToGl'     => false,
            ]);

            $balance = $newBalance;
            $currentDate->modify('+' . $daysPerPeriod . ' days');
        }

        return $out;
    }

    /**
     * Recalculate the schedule from $effectiveDate forward, applying all rate
     * changes and payment events on or before each payment date.
     *
     * For each future payment date, the applicable rate is the most recent
     * rate change on or before that date. The payment amount stays as-is
     * (contracted or original); only the interest/principal split changes.
     *
     * @param LoanDto                       $loan
     * @param ScheduleEntryDto[]            $existingSchedule
     * @param string                        $effectiveDate
     * @return ScheduleEntryDto[]
     * @throws InvalidLoanDataException
     * @throws CalculationException
     */
    private function recalculateScheduleWithRates(LoanDto $loan, array $existingSchedule, string $effectiveDate): array
    {
        $periodsPerYear = $loan->paymentsPerYear;
        $n = $loan->numberOfPayments;
        $payment = $loan->contractedPayment !== null
            ? round((float)$loan->contractedPayment, 2)
            : $this->scheduleCalculator->calculate($loan->principal, $loan->interestRate, 'monthly', $n);

        // Find the base row just before the effective date.
        $baseRow = null;
        foreach ($existingSchedule as $row) {
            if ($row->paymentDate <= $effectiveDate) {
                $baseRow = $row;
            } else {
                break;
            }
        }

        if ($baseRow === null) {
            $balance = $loan->principal;
            $nextDate = new \DateTime($loan->startDate);
            $startNumber = 1;
        } else {
            $balance = (float)$baseRow->endingBalance;
            $nextDate = (new \DateTime($baseRow->paymentDate))
                ->modify('+' . (int)round(365.0 / $periodsPerYear) . ' days');
            $startNumber = (int)$baseRow->paymentNumber + 1;
        }

        // Apply cumulative events on/before effectiveDate.
        $events = $this->loanRepository->getLoanEvents($loan->id);
        foreach ($events as $event) {
            if (!isset($event['event_date']) || $event['event_date'] > $effectiveDate) {
                continue;
            }
            $amt = (float)($event['amount'] ?? 0.0);
            if ($event['event_type'] === 'extra') {
                $balance -= $amt;
            } elseif ($event['event_type'] === 'skip') {
                $balance += $amt;
            }
        }
        $balance = round(max(0.0, $balance), 2);

        if ($balance <= 0.0) {
            return [];
        }

        $rates = $this->loanRepository->getLoanRates($loan->id);
        $daysPerPeriod = (int)round(365.0 / $periodsPerYear);
        $remaining = $n - ($startNumber - 1);
        $remaining = max(1, $remaining);

        $out = [];
        $currentDate = $nextDate;
        for ($i = $startNumber; $i <= $n; $i++) {
            // Find the most recent rate on or before this payment date.
            $applicableRate = $loan->interestRate;
            foreach ($rates as $rateRow) {
                if (!isset($rateRow['effective_date']) || $rateRow['effective_date'] > $currentDate->format('Y-m-d')) {
                    continue;
                }
                $applicableRate = (float)($rateRow['interest_rate'] ?? $loan->interestRate);
            }

            $periodicRate = ($applicableRate / 100.0) / $periodsPerYear;
            $interest = round($balance * $periodicRate, 2);
            $isLast = ($i === $n);
            if ($isLast) {
                $principal = $balance;
                $interest = round(max(0.0, $payment - $principal), 2);
                $payment = round($principal + $interest, 2);
            } else {
                $principal = round($payment - $interest, 2);
            }
            $newBalance = round(max(0.0, $balance - $principal), 2);

            $out[] = new ScheduleEntryDto([
                'paymentNumber'  => $i,
                'paymentDate'    => $currentDate->format('Y-m-d'),
                'beginningBalance'=> round($balance, 2),
                'paymentAmount'  => round($payment, 2),
                'principalPayment'=> round($principal, 2),
                'interestPayment' => $interest,
                'endingBalance'  => $newBalance,
                'postedToGl'     => false,
            ]);

            $balance = $newBalance;
            $currentDate->modify('+' . $daysPerPeriod . ' days');
        }

        return $out;
    }

    /**
     * Validate loan input data.
     *
     * @param LoanDto $loan
     * @throws InvalidLoanDataException
     */
    private function validateLoan(LoanDto $loan): void
    {
        if (trim($loan->borrowerName) === '') {
            throw new InvalidLoanDataException('borrowerName is required');
        }
        if ($loan->principal <= 0.0) {
            throw new InvalidLoanDataException('principal must be greater than 0');
        }
        if ($loan->interestRate < 0.0) {
            throw new InvalidLoanDataException('interestRate cannot be negative');
        }
        if ($loan->termYears <= 0) {
            throw new InvalidLoanDataException('termYears must be greater than 0');
        }
        if ($loan->paymentsPerYear <= 0) {
            throw new InvalidLoanDataException('paymentsPerYear must be greater than 0');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $loan->startDate)) {
            throw new InvalidLoanDataException('startDate must be YYYY-MM-DD');
        }
    }
}

/**
 * Interface for posting amortization journal entries to the GL.
 *
 * Implementations live in the FA adapter module (ksf_FA_Amortization) where
 * FA's GL functions are available. The standalone package only declares the
 * contract.
 *
 * @since 1.0.0
 */
interface GlPosterInterface
{
    /**
     * Post loan origination journal entries.
     *
     * @param int    $loanId
     * @param LoanDto $loan
     * @param ScheduleEntryDto[] $schedule
     * @return void
     */
    public function postLoanOrigination(int $loanId, LoanDto $loan, array $schedule): void;
}
