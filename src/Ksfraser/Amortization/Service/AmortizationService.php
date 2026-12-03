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
 *   - Produce GL journal entry lines for each schedule row
 *
 * Platform persistence and GL posting are delegated to injected collaborators
 * (LoanRepositoryInterface, GlPosterInterface) so this class stays framework
 * agnostic and unit-testable.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-001 (loan register)
 * @BABOK Related: FR-AM-002 (schedule calculation)
 * @BABOK Related: FR-AM-003 (GL journal entries)
 */
class AmortizationService
{
    /** @var LoanRepositoryInterface */
    private $loanRepository;
    /** @var ScheduleCalculator */
    private $scheduleCalculator;
    /** @var GlPosterInterface|null */
    private $glPoster;

    /**
     * @param LoanRepositoryInterface $loanRepository
     * @param ScheduleCalculator      $scheduleCalculator
     * @param GlPosterInterface|null  $glPoster
     */
    public function __construct(
        LoanRepositoryInterface $loanRepository,
        ScheduleCalculator $scheduleCalculator = null,
        GlPosterInterface $glPoster = null
    ) {
        $this->loanRepository = $loanRepository;
        $this->scheduleCalculator = $scheduleCalculator ?: new ScheduleCalculator();
        $this->glPoster = $glPoster;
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
