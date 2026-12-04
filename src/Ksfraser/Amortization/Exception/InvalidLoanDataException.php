<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Exception;

/**
 * Thrown when amortization input data fails validation.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-001-001 (register loan - validation)
 */
class InvalidLoanDataException extends \InvalidArgumentException
{
    public function __construct(string $message, array $context = [])
    {
        parent::__construct($message);
        $this->context = $context;
    }

    /** @var array */
    public $context;
}

/**
 * Thrown when a requested loan record does not exist.
 *
 * @since 1.0.0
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

/**
 * Thrown when an amortization calculation cannot be completed.
 *
 * @since 1.0.0
 */
class CalculationException extends \RuntimeException
{
    public function __construct(string $message, array $context = [])
    {
        parent::__construct($message);
        $this->context = $context;
    }

    /** @var array */
    public $context;
}
