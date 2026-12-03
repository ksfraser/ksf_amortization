<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Repository;

use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Exception\LoanNotFoundException;

/**
 * Loan repository interface — persistence abstraction for the loan register.
 *
 * Implementations may target any data store (FA db, WordPress, etc).
 *
 * @since 1.0.0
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
}
