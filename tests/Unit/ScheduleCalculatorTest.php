<?php
declare(strict_types=1);

namespace Tests\Unit;

use Ksfraser\Amortization\Calculator\ScheduleCalculator;
use Ksfraser\Amortization\Dto\LoanDto;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-AM-001-002-001
 */
class ScheduleCalculatorTest extends TestCase
{
    /** @var ScheduleCalculator */
    private $calc;

    protected function setUp(): void
    {
        $this->calc = new ScheduleCalculator();
    }

    public function testProducesExpectedNumberOfRows(): void
    {
        $loan = new LoanDto([
            'borrowerName'   => 'Test Borrower',
            'startDate'      => '2026-01-01',
            'interestRate'   => 5.0,
            'principal'      => 10000.0,
            'termYears'      => 1,
            'paymentsPerYear'=> 12,
        ]);
        $schedule = $this->calc->calculate($loan);
        $this->assertCount(12, $schedule);
    }

    public function testEndingBalanceIsZeroOnLastRow(): void
    {
        $loan = new LoanDto([
            'borrowerName'   => 'Test Borrower',
            'startDate'      => '2026-01-01',
            'interestRate'   => 5.0,
            'principal'      => 1000.0,
            'termYears'      => 1,
            'paymentsPerYear'=> 12,
        ]);
        $schedule = $this->calc->calculate($loan);
        $last = end($schedule);
        $this->assertSame(0.0, $last->endingBalance);
    }

    public function testInterestPortionDeclinesOverTime(): void
    {
        $loan = new LoanDto([
            'borrowerName'   => 'B',
            'startDate'      => '2026-01-01',
            'interestRate'   => 6.0,
            'principal'      => 12000.0,
            'termYears'      => 2,
            'paymentsPerYear'=> 12,
        ]);
        $schedule = $this->calc->calculate($loan);
        // Interest portion declines; first exceeds last.
        $firstInterest  = $schedule[0]->interestPayment;
        $lastInterest   = $schedule[count($schedule) - 1]->interestPayment;
        $this->assertGreaterThan($lastInterest, $firstInterest);
    }
}
