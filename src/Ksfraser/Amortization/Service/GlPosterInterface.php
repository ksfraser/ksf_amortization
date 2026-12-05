<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Service;

use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;

/**
 * Interface for posting amortization journal entries to the GL.
 *
 * Implementations live in the FA adapter module (ksf_FA_Amortization) where
 * FA's GL functions are available. The standalone package only declares the
 * contract.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-003 (GL journal entries)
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
