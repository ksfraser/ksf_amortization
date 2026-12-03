<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Service;

use Ksfraser\Amortization\Dto\JournalEntryDto;
use Ksfraser\Amortization\Dto\JournalEntryLineDto;
use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\RecurrentJournalTemplateDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Exception\InvalidLoanDataException;
use Ksfraser\Amortization\Repository\LoanRepositoryInterface;

/**
 * RecurrentJournalService — generates and manages the recurring journal entries
 * for a loan's amortization schedule.
 *
 * Each schedule row produces one journal entry:
 *   Dr Loan Liability      (principal portion)
 *   Dr Interest Expense    (interest portion)
 *   Cr Cash / Bank         (full payment)
 *
 * When a loan event (extra payment, skip, double payment, annual lump sum)
 * changes the schedule, future unposted entries are voided and regenerated
 * from the recalculated schedule.
 *
 * Framework-agnostic: posting itself is delegated to GlPosterInterface.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-003 (recurrent GL journal entries)
 * @BABOK Related: FR-AM-004 (void and re-post on schedule change)
 */
class RecurrentJournalService
{
    /** @var LoanRepositoryInterface */
    private $loanRepository;
    /** @var GlPosterInterface|null */
    private $glPoster;

    public function __construct(LoanRepositoryInterface $loanRepository, GlPosterInterface $glPoster = null)
    {
        $this->loanRepository = $loanRepository;
        $this->glPoster = $glPoster;
    }

    /**
     * Generate the full set of journal entries for a loan from its schedule.
     *
     * @param int $loanId
     * @param RecurrentJournalTemplateDto $template
     * @return JournalEntryDto[] indexed by schedule row
     * @throws InvalidLoanDataException
     */
    public function generateEntries(int $loanId, RecurrentJournalTemplateDto $template): array
    {
        $schedule = $this->loanRepository->findSchedule($loanId);
        if (empty($schedule)) {
            throw new InvalidLoanDataException('No schedule found for loan #' . $loanId);
        }

        $entries = [];
        $limit = $template->numberOfPostings !== null
            ? min($template->numberOfPostings, count($schedule))
            : count($schedule);

        $seq = 1;
        foreach ($schedule as $row) {
            if (!$row instanceof ScheduleEntryDto) {
                continue;
            }
            if ($seq > $limit) {
                break;
            }
            if ($row->endingBalance < 0 && $seq > 1) {
                // Skip rows after the loan is paid off.
                break;
            }

            $reference = sprintf('Loan #%d Payment #%d', $loanId, (int)$row->paymentNumber);

            $lines = [
                new JournalEntryLineDto([
                    'account' => $template->loanLiabilityAccount,
                    'type'    => 'debit',
                    'amount'  => $row->principalPayment,
                    'memo'    => sprintf('Principal — payment %d', (int)$row->paymentNumber),
                ]),
                new JournalEntryLineDto([
                    'account' => $template->interestExpenseAccount,
                    'type'    => 'debit',
                    'amount'  => $row->interestPayment,
                    'memo'    => sprintf('Interest — payment %d', (int)$row->paymentNumber),
                ]),
                new JournalEntryLineDto([
                    'account' => $template->cashBankAccount,
                    'type'    => 'credit',
                    'amount'  => $row->paymentAmount,
                    'memo'    => sprintf('Payment — payment %d', (int)$row->paymentNumber),
                ]),
            ];

            $entries[] = new JournalEntryDto([
                'postingDate' => $row->paymentDate,
                'reference'   => $reference,
                'lines'       => $lines,
            ]);
            $seq++;
        }

        return $entries;
    }

    /**
     * Post all generated (unposted) journal entries for a loan via the GL poster.
     *
     * @param int $loanId
     * @param RecurrentJournalTemplateDto $template
     * @return int number of entries posted
     * @throws InvalidLoanDataException
     * @throws \RuntimeException when no GL poster is configured
     */
    public function postEntries(int $loanId, RecurrentJournalTemplateDto $template): int
    {
        if ($this->glPoster === null) {
            throw new \RuntimeException('No GlPoster configured; cannot post journal entries.');
        }

        $entries = $this->generateEntries($loanId, $template);
        $count = 0;
        foreach ($entries as $entry) {
            $this->glPoster->postJournalEntry($loanId, $entry);
            $count++;
        }
        return $count;
    }

    /**
     * Void all future unposted journal entries for a loan (from $fromDate onward)
     * and regenerate + repost them from the current schedule.
     *
     * This is the "void and re-insert" pattern: entries already posted to the GL
     * are reversed (a reversing entry is posted), then the schedule is
     * recalculated and future entries are regenerated.
     *
     * @param int $loanId
     * @param RecurrentJournalTemplateDto $template
     * @param string $fromDate YYYY-MM-DD — first date affected by the event
     * @return int number of regenerated entries posted
     * @throws InvalidLoanDataException
     * @throws \RuntimeException when no GL poster is configured
     */
    public function voidAndRepostFuture(int $loanId, RecurrentJournalTemplateDto $template, string $fromDate): int
    {
        if ($this->glPoster === null) {
            throw new \RuntimeException('No GlPoster configured; cannot void and repost.');
        }

        $schedule = $this->loanRepository->findSchedule($loanId);
        if (empty($schedule)) {
            throw new InvalidLoanDataException('No schedule found for loan #' . $loanId);
        }

        $dtFrom = new \DateTime($fromDate);

        $posted = 0;
        foreach ($schedule as $row) {
            if (!$row instanceof ScheduleEntryDto) {
                continue;
            }
            $dtRow = new \DateTime($row->paymentDate);
            if ($dtRow < $dtFrom) {
                continue; // past — leave as-is
            }
            if (!empty($row->postedToGl) && $row->postedToGl === '1') {
                // Already posted: post a reversing entry first.
                $this->glPoster->postReversingEntry($loanId, $row, $row->paymentDate);
            }
            // Regenerate this row's entry and post it.
            $reference = sprintf('Loan #%d Payment #%d (recalculated)', $loanId, (int)$row->paymentNumber);
            $entry = new JournalEntryDto([
                'postingDate' => $row->paymentDate,
                'reference'   => $reference,
                'lines'       => [
                    new JournalEntryLineDto([
                        'account' => $template->loanLiabilityAccount,
                        'type'    => 'debit',
                        'amount'  => $row->principalPayment,
                        'memo'    => 'Reversed & reposted principal — payment ' . (int)$row->paymentNumber,
                    ]),
                    new JournalEntryLineDto([
                        'account' => $template->interestExpenseAccount,
                        'type'    => 'debit',
                        'amount'  => $row->interestPayment,
                        'memo'    => 'Reversed & reposted interest — payment ' . (int)$row->paymentNumber,
                    ]),
                    new JournalEntryLineDto([
                        'account' => $template->cashBankAccount,
                        'type'    => 'credit',
                        'amount'  => $row->paymentAmount,
                        'memo'    => 'Reversed & reposted payment — payment ' . (int)$row->paymentNumber,
                    ]),
                ],
            ]);
            $this->glPoster->postJournalEntry($loanId, $entry);
            $posted++;
        }

        return $posted;
    }
}

/**
 * Interface for posting journal entries to the GL.
 *
 * Implemented by the FA adapter (ksf_FA_Amortization) where add_gl_trans /
 * insert_gl_trans are available. Declared here so the standalone package stays
 * framework-agnostic.
 *
 * @since 1.0.0
 */
interface JournalPosterInterface
{
    /**
     * Post a single journal entry.
     *
     * @param int $loanId
     * @param JournalEntryDto $entry
     * @return void
     */
    public function postJournalEntry(int $loanId, JournalEntryDto $entry): void;

    /**
     * Post a reversing entry for an already-posted schedule row.
     *
     * @param int $loanId
     * @param ScheduleEntryDto $row
     * @param string $reversalDate
     * @return void
     */
    public function postReversingEntry(int $loanId, ScheduleEntryDto $row, string $reversalDate): void;
}
