<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Exception;

/**
 * Thrown when an amortization calculation cannot be completed.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-002 (schedule calculation)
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
