<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * A variable interest rate period for a loan.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-011 (variable interest rates)
 */
class LoanRateDto
{
    /** @var int|null */
    public $id;
    /** @var int loan id */
    public $loanId;
    /** @var string YYYY-MM-DD effective date */
    public $effectiveDate;
    /** @var float annual interest rate % */
    public $interestRate;
    /** @var string fixed | variable | adjustment */
    public $rateType;
    /** @var string|null notes */
    public $notes;
    /** @var string|null created_at */
    public $createdAt;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->id          = $data['id'] ?? null;
        $this->loanId      = (int)($data['loanId'] ?? 0);
        $this->effectiveDate = $data['effectiveDate'] ?? '';
        $this->interestRate  = (float)($data['interestRate'] ?? 0.0);
        $this->rateType      = $data['rateType'] ?? 'variable';
        $this->notes         = $data['notes'] ?? '';
        $this->createdAt     = $data['createdAt'] ?? null;
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'loanId'       => $this->loanId,
            'effectiveDate'=> $this->effectiveDate,
            'interestRate' => $this->interestRate,
            'rateType'     => $this->rateType,
            'notes'        => $this->notes,
            'createdAt'    => $this->createdAt,
        ];
    }
}
