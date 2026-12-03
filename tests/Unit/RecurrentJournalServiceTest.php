<?php
declare(strict_types=1);

namespace Tests\Unit;

use Ksfraser\Amortization\Dto\JournalEntryDto;
use Ksfraser\Amortization\Dto\JournalEntryLineDto;
use Ksfraser\Amortization\Dto\RecurrentJournalTemplateDto;
use Ksfraser\Amortization\Dto\ScheduleEntryDto;
use Ksfraser\Amortization\Repository\LoanRepositoryInterface;
use Ksfraser\Amortization\Service\RecurrentJournalService;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-AM-003-001-001
 */
class RecurrentJournalServiceTest extends TestCase
{
    /** @var \PHPUnit\Framework\MockObject\MockObject|LoanRepositoryInterface */
    private $repo;

    protected function setUp(): void
    {
        $this->repo = $this->createMock(LoanRepositoryInterface::class);
    }

    public function testGenerateEntriesSplitsPrincipalAndInterest(): void
    {
        $loanId = 7;
        $this->repo->method('findSchedule')->willReturn([
            new ScheduleEntryDto([
                'paymentNumber'  => 1,
                'paymentDate'    => '2026-02-01',
                'beginningBalance'=> 10000.00,
                'paymentAmount'  => 100.00,
                'principalPayment'=> 80.00,
                'interestPayment' => 20.00,
                'endingBalance'  => 9920.00,
            ]),
            new ScheduleEntryDto([
                'paymentNumber'  => 2,
                'paymentDate'    => '2026-03-01',
                'beginningBalance'=> 9920.00,
                'paymentAmount'  => 100.00,
                'principalPayment'=> 82.00,
                'interestPayment' => 18.00,
                'endingBalance'  => 9838.00,
            ]),
        ]);

        $template = new RecurrentJournalTemplateDto([
            'loanId'                => $loanId,
            'loanLiabilityAccount'  => '1200',
            'interestExpenseAccount'=> '6200',
            'cashBankAccount'       => '1000',
            'startDate'             => '2026-01-01',
            'status'                => 'active',
        ]);

        $service = new RecurrentJournalService($this->repo);
        $entries = $service->generateEntries($loanId, $template);

        $this->assertCount(2, $entries);
        $first = $entries[0];
        $this->assertSame('2026-02-01', $first->postingDate);
        $this->assertCount(3, $first->lines);

        // Dr Loan Liability 80
        $drLiab = $first->lines[0];
        $this->assertSame('1200', $drLiab->account);
        $this->assertSame('debit', $drLiab->type);
        $this->assertSame(80.00, $drLiab->amount);

        // Dr Interest Expense 20
        $drInt = $first->lines[1];
        $this->assertSame('6200', $drInt->account);
        $this->assertSame('debit', $drInt->type);
        $this->assertSame(20.00, $drInt->amount);

        // Cr Cash/Bank 100
        $crCash = $first->lines[2];
        $this->assertSame('1000', $crCash->account);
        $this->assertSame('credit', $crCash->type);
        $this->assertSame(100.00, $crCash->amount);
    }

    public function testGenerateEntriesRespectsNumberOfPostings(): void
    {
        $this->repo->method('findSchedule')->willReturn(array_map(function ($i) {
            return new ScheduleEntryDto([
                'paymentNumber'  => $i,
                'paymentDate'    => '2026-0'.$i.'-01',
                'beginningBalance'=> 1000.00,
                'paymentAmount'  => 100.00,
                'principalPayment'=> 80.00,
                'interestPayment' => 20.00,
                'endingBalance'  => 920.00,
            ]);
        }, range(1, 5)));

        $template = new RecurrentJournalTemplateDto([
            'loanId'                => 1,
            'loanLiabilityAccount'  => '1200',
            'interestExpenseAccount'=> '6200',
            'cashBankAccount'       => '1000',
            'startDate'             => '2026-01-01',
            'numberOfPostings'      => 2,
            'status'                => 'active',
        ]);

        $service = new RecurrentJournalService($this->repo);
        $entries = $service->generateEntries(1, $template);

        $this->assertCount(2, $entries);
    }

    public function testNoScheduleThrows(): void
    {
        $this->repo->method('findSchedule')->willReturn([]);
        $template = new RecurrentJournalTemplateDto([
            'loanId'                => 1,
            'loanLiabilityAccount'  => '1200',
            'interestExpenseAccount'=> '6200',
            'cashBankAccount'       => '1000',
            'startDate'             => '2026-01-01',
            'status'                => 'active',
        ]);
        $service = new RecurrentJournalService($this->repo);
        $this->expectException(\Ksfraser\Amortization\Exception\InvalidLoanDataException::class);
        $service->generateEntries(1, $template);
    }

    public function testJournalEntryToArrayRoundTrip(): void
    {
        $entry = new JournalEntryDto([
            'postingDate' => '2026-02-01',
            'reference'   => 'Loan #7 Payment #1',
            'lines'       => [
                new JournalEntryLineDto(['account' => '1200', 'type' => 'debit', 'amount' => 80.00, 'memo' => 'Principal']),
                new JournalEntryLineDto(['account' => '6200', 'type' => 'debit', 'amount' => 20.00, 'memo' => 'Interest']),
                new JournalEntryLineDto(['account' => '1000', 'type' => 'credit', 'amount' => 100.00, 'memo' => 'Payment']),
            ],
        ]);
        $arr = $entry->toArray();
        $this->assertSame('2026-02-01', $arr['postingDate']);
        $this->assertSame('Loan #7 Payment #1', $arr['reference']);
        $this->assertCount(3, $arr['lines']);
        $this->assertSame('1200', $arr['lines'][0]['account']);
        $this->assertSame('credit', $arr['lines'][2]['type']);
    }
}

/**
 * @BABOK Related: UT-AM-003-001-002
 */
class JournalEntryLineDtoTest extends TestCase
{
    public function testDefaults(): void
    {
        $line = new JournalEntryLineDto();
        $this->assertSame('', $line->account);
        $this->assertSame('debit', $line->type);
        $this->assertSame(0.0, $line->amount);
        $this->assertSame('', $line->memo);
    }

    public function testValues(): void
    {
        $line = new JournalEntryLineDto(['account' => '5000', 'type' => 'credit', 'amount' => 123.45, 'memo' => 'test']);
        $this->assertSame('5000', $line->account);
        $this->assertSame('credit', $line->type);
        $this->assertSame(123.45, $line->amount);
        $this->assertSame('test', $line->memo);
    }
}
