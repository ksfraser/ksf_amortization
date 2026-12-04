<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Calculator;

use Ksfraser\Amortization\Exception\InvalidLoanDataException;

/**
 * Amortization payment calculator.
 *
 * Computes the periodic payment amount using the standard PMT formula and
 * generates full amortization schedules.
 *
 * Supported frequencies: monthly (12), biweekly (26), weekly (52), daily (365),
 * semiannual (2), annual (1).
 *
 * PHP 7.3 compatible.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-002 (schedule calculation - PMT formula)
 */
class PaymentCalculator
{
    private static $frequencies = [
        'monthly'   => 12,
        'biweekly'  => 26,
        'weekly'    => 52,
        'daily'     => 365,
        'semiannual'=> 2,
        'annual'    => 1,
    ];

    /**
     * Calculate the periodic payment amount via PMT formula.
     *
     * PMT = P * r * (1 + r)^n / ((1 + r)^n - 1)
     *
     * @param float $principal        Loan principal (> 0)
     * @param float $annualRatePercent Annual interest rate as a percent (e.g. 5.0)
     * @param string $frequency       Payment frequency key
     * @param int   $numberOfPayments Total payment count (> 0)
     * @return float Payment amount rounded to 2 decimals
     * @throws InvalidLoanDataException
     */
    public function calculate(
        float $principal,
        float $annualRatePercent,
        string $frequency,
        int $numberOfPayments
    ): float {
        if ($principal <= 0.0) {
            throw new InvalidLoanDataException('Principal must be greater than 0');
        }
        if ($numberOfPayments <= 0) {
            throw new InvalidLoanDataException('Number of payments must be greater than 0');
        }
        $freq = strtolower($frequency);
        if (!isset(self::$frequencies[$freq])) {
            throw new InvalidLoanDataException(
                sprintf('Unknown frequency "%s". Supported: %s', $frequency, implode(', ', array_keys(self::$frequencies)))
            );
        }

        $periodsPerYear = self::$frequencies[$freq];
        $periodicRate = ($annualRatePercent / 100.0) / $periodsPerYear;

        if ($periodicRate == 0.0) {
            return round($principal / $numberOfPayments, 2);
        }

        $compound = pow(1.0 + $periodicRate, $numberOfPayments);
        $payment = $principal * $periodicRate * $compound / ($compound - 1.0);

        return round($payment, 2);
    }

    /**
     * Periods per year for a frequency key.
     *
     * @param string $frequency
     * @return int
     * @throws InvalidLoanDataException
     */
    public static function periodsPerYear(string $frequency): int
    {
        $freq = strtolower($frequency);
        if (!isset(self::$frequencies[$freq])) {
            throw new InvalidLoanDataException('Unknown frequency: ' . $frequency);
        }
        return self::$frequencies[$freq];
    }

    /**
     * Approximate days per payment period.
     *
     * @param string $frequency
     * @return int
     * @throws InvalidLoanDataException
     */
    public static function daysPerPeriod(string $frequency): int
    {
        return (int)round(365.0 / self::periodsPerYear($frequency));
    }
}
