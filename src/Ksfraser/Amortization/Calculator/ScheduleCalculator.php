<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Calculator;

use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Exception\CalculationException;
use Ksfraser\Amortization\Exception\InvalidLoanDataException;

/**
 * Generates a full amortization schedule from a LoanDto.
 *
 * Each row: beginning balance, payment, principal portion, interest portion,
 * ending balance. Final payment adjusted so ending balance reaches 0.00.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-002 (amortization schedule generation)
 */
class ScheduleCalculator
{
    /** @var PaymentCalculator */
    private $paymentCalculator;

    public function __construct(PaymentCalculator $paymentCalculator = null)
    {
        $this->paymentCalculator = $paymentCalculator ?: new PaymentCalculator();
    }

    /**
     * Calculate the complete schedule for a loan.
     *
     * @param LoanDto $loan
     * @return ScheduleEntryDto[] indexed 0..n-1
     * @throws InvalidLoanDataException
     * @throws CalculationException
     */
    public function calculate(LoanDto $loan): array
    {
        $principal = $loan->principal;
        $rate = $loan->interestRate;
        $freq = 'monthly';
        $periodsPerYear = $loan->paymentsPerYear;
        $n = $loan->numberOfPayments;

        if ($n <= 0) {
            throw new InvalidLoanDataException('numberOfPayments must be > 0');
        }

        $payment = $loan->contractedPayment !== null
            ? round((float)$loan->contractedPayment, 2)
            : $this->paymentCalculator->calculate($principal, $rate, $freq, $n);

        $balance = $principal;
        $date = new \DateTime($loan->startDate);
        $intervalDays = self::daysPerPeriod($freq);
        $entries = [];

        for ($i = 1; $i <= $n; $i++) {
            $periodicRate = ($rate / 100.0) / $periodsPerYear;
            $interest = round($balance * $periodicRate, 2);

            if ($i === $n) {
                // final payment: bring balance to zero
                $principalPart = $balance;
                $interest = round(max(0.0, $payment - $principalPart), 2);
                $payment = round($principalPart + $interest, 2);
            } else {
                $principalPart = round($payment - $interest, 2);
            }

            $newBalance = round(max(0.0, $balance - $principalPart), 2);

            $entries[] = new ScheduleEntryDto([
                'paymentNumber'   => $i,
                'paymentDate'     => $date->format('Y-m-d'),
                'beginningBalance'=> round($balance, 2),
                'paymentAmount'   => round($payment, 2),
                'principalPayment'=> round($principalPart, 2),
                'interestPayment' => $interest,
                'endingBalance'   => $newBalance,
            ]);

            $balance = $newBalance;
            $date->modify(sprintf('+%d days', $intervalDays));
        }

        return $entries;
    }

    /**
     * @param string $frequency
     * @return int
     */
    private static function daysPerPeriod(string $frequency): int
    {
        return (int)round(365.0 / PaymentCalculator::periodsPerYear($frequency));
    }
}
