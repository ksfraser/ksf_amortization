<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * Single row of an amortization schedule.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-002 (amortization schedule generation)
 */
class ScheduleEntryDto
{
    /** @var int */
    public $paymentNumber;
    /** @var string YYYY-MM-DD */
    public $paymentDate;
    /** @var float */
    public $beginningBalance;
    /** @var float */
    public $paymentAmount;
    /** @var float */
    public $principalPayment;
    /** @var float */
    public $interestPayment;
    /** @var float */
    public $endingBalance;
    /** @var bool whether this row's journal entry has been posted to the GL */
    public $postedToGl = false;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->paymentNumber   = (int)($data['paymentNumber'] ?? 0);
        $this->paymentDate     = $data['paymentDate'] ?? '';
        $this->beginningBalance= (float)($data['beginningBalance'] ?? 0.0);
        $this->paymentAmount   = (float)($data['paymentAmount'] ?? 0.0);
        $this->principalPayment= (float)($data['principalPayment'] ?? 0.0);
        $this->interestPayment = (float)($data['interestPayment'] ?? 0.0);
        $this->endingBalance   = (float)($data['endingBalance'] ?? 0.0);
        $this->postedToGl      = !empty($data['postedToGl']);
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'paymentNumber'   => $this->paymentNumber,
            'paymentDate'     => $this->paymentDate,
            'beginningBalance'=> $this->beginningBalance,
            'paymentAmount'   => $this->paymentAmount,
            'principalPayment'=> $this->principalPayment,
            'interestPayment' => $this->interestPayment,
            'endingBalance'   => $this->endingBalance,
            'postedToGl'      => $this->postedToGl,
        ];
    }
}
