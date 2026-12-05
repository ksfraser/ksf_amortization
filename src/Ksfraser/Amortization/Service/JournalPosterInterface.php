<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Service;

use Ksfraser\Amortization\Dto\JournalEntryDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;

/**
 * Interface for posting journal entries to the GL.
 *
 * Implemented by the FA adapter (ksf_FA_Amortization) where add_gl_trans /
 * insert_gl_trans are available. Declared here so the standalone package stays
 * framework-agnostic.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-003 (GL journal entries)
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
