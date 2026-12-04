<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Exception;

/**
 * Thrown when a requested loan record does not exist.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-001-001 (register loan)
 */
class LoanNotFoundException extends \RuntimeException
{
    public function __construct(int $loanId, array $context = [])
    {
        parent::__construct(sprintf('Loan #%d not found', $loanId));
        $this->context = $context;
    }

    /** @var array */
    public $context;
}
