<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Repository;

use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\LoanEventDto;
use Ksfraser\Amortization\Dto\LoanRateDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Exception\LoanNotFoundException;

/**
 * Loan repository interface — persistence abstraction for the loan register.
 *
 * Implementations may target any data store (FA db, WordPress, etc).
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-001-001 (loan register persistence)
 */
interface LoanRepositoryInterface
{
    /**
     * Insert a new loan and return its new ID.
     *
     * @param LoanDto $loan
     * @return int
     * @throws \Exception
     */
    public function insert(LoanDto $loan): int;

    /**
     * Fetch a loan by ID.
     *
     * @param int $id
     * @return LoanDto
     * @throws LoanNotFoundException
     */
    public function findById(int $id): LoanDto;

    /**
     * Update an existing loan.
     *
     * @param LoanDto $loan
     * @return void
     * @throws LoanNotFoundException
     */
    public function update(LoanDto $loan): void;

    /**
     * Delete a loan (and its schedule rows).
     *
     * @param int $id
     * @return void
     * @throws LoanNotFoundException
     */
    public function delete(int $id): void;

    /**
     * List all loans, optionally filtered.
     *
     * @param array $filters { status?, borrowerType?, borrowerName? }
     * @return LoanDto[]
     */
    public function findAll(array $filters = []): array;

    /**
     * Insert schedule rows for a loan.
     *
     * @param int $loanId
     * @param ScheduleEntryDto[] $entries
     * @return void
     */
    public function insertSchedule(int $loanId, array $entries): void;

    /**
     * Fetch schedule rows for a loan.
     *
     * @param int $loanId
     * @return ScheduleEntryDto[]
     */
    public function findSchedule(int $loanId): array;

    /**
     * Record a loan event (extra payment, skip, double payment, lump sum).
     *
     * @param int $loanId
     * @param LoanEventDto $event
     * @return int event id
     * @throws \Exception
     */
    public function insertLoanEvent(int $loanId, LoanEventDto $event): int;

    /**
     * Fetch all loan events for a loan.
     *
     * @param int $loanId
     * @return array<string, mixed>[] each row: id, loan_id, event_type, event_date, amount, notes
     */
    public function getLoanEvents(int $loanId): array;

    /**
     * Replace schedule rows on/after $fromDate with the recalculated rows.
     * Rows before $fromDate are left untouched; existing rows from $fromDate
     * onward are removed and the new rows inserted.
     *
     * @param int $loanId
     * @param string $fromDate YYYY-MM-DD
     * @param ScheduleEntryDto[] $newRows
     * @return void
     * @throws \Exception
     */
    public function replaceScheduleAfter(int $loanId, string $fromDate, array $newRows): void;

    /**
     * Record a variable interest rate change effective on a date.
     *
     * @param int $loanId
     * @param LoanRateDto $rate
     * @return int rate id
     * @throws \Exception
     */
    public function insertLoanRate(int $loanId, LoanRateDto $rate): int;

    /**
     * Fetch all rate periods for a loan, ordered by effective_date.
     *
     * @param int $loanId
     * @return array<string, mixed>[] each row: id, loan_id, effective_date, interest_rate, rate_type, notes
     */
    public function getLoanRates(int $loanId): array;
}
