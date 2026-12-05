<?php
declare(strict_types=1);

namespace Tests\Unit;

use Ksfraser\Amortization\Dto\LoanDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Repository\LoanRepositoryInterface;
use Ksfraser\Amortization\Service\AmortizationService;
use Ksfraser\Amortization\Service\RecurrentJournalService;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: FR-AM-011 (variable interest rates)
 */
class AmortizationServiceRateTest extends TestCase
{
    /** @var \PHPUnit\Framework\MockObject\MockObject|LoanRepositoryInterface */
    private $repo;

    /** @var \PHPUnit\Framework\MockObject\MockObject|RecurrentJournalService */
    private $journalService;

    protected function setUp(): void
    {
        $this->repo = $this->createMock(LoanRepositoryInterface::class);
        $this->journalService = $this->createMock(RecurrentJournalService::class);
    }

    public function testRecordRateChangePersistsRateAndRecalculates(): void
    {
        $loanId = 7;
        $this->repo->method('findSchedule')->willReturn([
            new ScheduleEntryDto([
                'paymentNumber' => 1, 'paymentDate' => '2026-02-01',
                'beginningBalance' => 10000.00, 'paymentAmount' => 100.00,
                'principalPayment' => 80.00, 'interestPayment' => 20.00,
                'endingBalance' => 9920.00,
            ]),
        ]);
        $this->repo->method('findById')->willReturn(new LoanDto([
            'id' => $loanId, 'borrowerName' => 'Test', 'startDate' => '2026-01-01',
            'interestRate' => 5.0, 'principal' => 10000.00, 'termYears' => 1,
            'paymentsPerYear' => 12, 'numberOfPayments' => 12,
            'regularPayment' => 100.00, 'status' => 'active',
        ]));
        $this->repo->method('getLoanEvents')->willReturn([]);
        $this->repo->method('getLoanRates')->willReturn([]);
        $this->repo->expects($this->once())
            ->method('insertLoanRate')
            ->willReturn(1);
        $this->repo->expects($this->once())
            ->method('replaceScheduleAfter');
        $this->journalService->expects($this->once())
            ->method('voidAndRepostFuture');

        $service = new AmortizationService($this->repo, null, null, $this->journalService);
        $service->recordRateChange($loanId, '2026-07-01', 7.50, 'Rate adjustment');

        $this->assertTrue(true);
    }

    public function testRecordRateChangeNegativeRateThrows(): void
    {
        $this->expectException(\Ksfraser\Amortization\Exception\InvalidLoanDataException::class);
        $service = new AmortizationService($this->repo, null, null, $this->journalService);
        $service->recordRateChange(1, '2026-07-01', -1.0, 'bad');
    }

    public function testRecordRateChangeInvalidDateThrows(): void
    {
        $this->expectException(\Ksfraser\Amortization\Exception\InvalidLoanDataException::class);
        $service = new AmortizationService($this->repo, null, null, $this->journalService);
        $service->recordRateChange(1, 'not-a-date', 5.0, 'bad');
    }
}
