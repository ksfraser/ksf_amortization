<?php
declare(strict_types=1);

namespace Tests\Unit;

use Ksfraser\Amortization\Calculator\PaymentCalculator;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-AM-001-001-001
 */
class PaymentCalculatorTest extends TestCase
{
    /** @var PaymentCalculator */
    private $calc;

    protected function setUp(): void
    {
        $this->calc = new PaymentCalculator();
    }

    public function testMonthlyPaymentKnownValues(): void
    {
        // $10,000 at 5% for 10 years (120 monthly payments) -> ~106.07
        $payment = $this->calc->calculate(10000.0, 5.0, 'monthly', 120);
        $this->assertSame(106.07, $payment);
    }

    public function testZeroInterestRateSimpleDivision(): void
    {
        $payment = $this->calc->calculate(10000.0, 0.0, 'monthly', 100);
        $this->assertSame(100.0, $payment);
    }

    public function testBiweeklyFrequency(): void
    {
        $payment = $this->calc->calculate(5000.0, 6.0, 'biweekly', 52);
        $this->assertIsFloat($payment);
        $this->assertGreaterThan(0.0, $payment);
    }

    public function testInvalidPrincipalThrows(): void
    {
        $this->expectException(\Ksfraser\Amortization\Exception\InvalidLoanDataException::class);
        $this->calc->calculate(0.0, 5.0, 'monthly', 12);
    }

    public function testInvalidFrequencyThrows(): void
    {
        $this->expectException(\Ksfraser\Amortization\Exception\InvalidLoanDataException::class);
        $this->calc->calculate(1000.0, 5.0, 'fortnightly', 12);
    }

    public function testPeriodsPerYear(): void
    {
        $this->assertSame(12, PaymentCalculator::periodsPerYear('monthly'));
        $this->assertSame(26, PaymentCalculator::periodsPerYear('biweekly'));
    }

    public function testDaysPerPeriod(): void
    {
        $this->assertSame(30, PaymentCalculator::daysPerPeriod('monthly'));
        $this->assertSame(14, PaymentCalculator::daysPerPeriod('biweekly'));
    }
}
