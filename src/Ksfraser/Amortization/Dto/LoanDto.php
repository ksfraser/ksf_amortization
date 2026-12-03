<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * Immutable value object representing a loan in the register.
 *
 * Fields accepted at origination:
 *   - startDate        : loan origination / first payment date (YYYY-MM-DD)
 *   - interestRate     : annual interest rate as a percentage (e.g. 5.0 = 5%)
 *   - principal        : initial principal amount
 *   - termYears        : loan term in years
 *   - paymentsPerYear  : number of payments per year (e.g. 12 monthly)
 *   - contractedPayment: optional contracted payment amount; when absent the
 *                        service calculates it via the PMT formula
 *   - borrowerName     : human-readable borrower name
 *   - borrowerType     : 'customer' | 'supplier' | 'employee' | 'other'
 *
 * @since 1.0.0
 */
class LoanDto
{
    /** @var int|null */
    public $id;
    /** @var string */
    public $borrowerName;
    /** @var string */
    public $borrowerType;
    /** @var string YYYY-MM-DD */
    public $startDate;
    /** @var float annual interest rate % */
    public $interestRate;
    /** @var float initial principal */
    public $principal;
    /** @var int term in years */
    public $termYears;
    /** @var int payments per year */
    public $paymentsPerYear;
    /** @var int total number of payments */
    public $numberOfPayments;
    /** @var float|null contracted payment override */
    public $contractedPayment;
    /** @var float calculated regular payment */
    public $regularPayment;
    /** @var string status: active | paid_off | closed */
    public $status;
    /** @var string|null created_at */
    public $createdAt;
    /** @var string|null GL account for principal reduction */
    public $loanLiabilityAccount;
    /** @var string|null GL account for interest expense */
    public $interestExpenseAccount;
    /** @var string|null GL account for cash/bank credit */
    public $cashBankAccount;

    /**
     * @param array $data {
     *     @var int|null id
     *     @var string borrowerName
     *     @var string borrowerType
     *     @var string startDate
     *     @var float interestRate
     *     @var float principal
     *     @var int termYears
     *     @var int paymentsPerYear
     *     @var float|null contractedPayment
     *     @var string|null status
     *     @var string|null createdAt
     * }
     */
    public function __construct(array $data = [])
    {
        $this->id             = $data['id'] ?? null;
        $this->borrowerName   = $data['borrowerName'] ?? '';
        $this->borrowerType   = $data['borrowerType'] ?? 'other';
        $this->startDate      = $data['startDate'] ?? '';
        $this->interestRate   = (float)($data['interestRate'] ?? 0.0);
        $this->principal      = (float)($data['principal'] ?? 0.0);
        $this->termYears      = (int)($data['termYears'] ?? 0);
        $this->paymentsPerYear= (int)($data['paymentsPerYear'] ?? 12);
        $this->numberOfPayments = $data['numberOfPayments'] ?? ($this->termYears * $this->paymentsPerYear);
        $this->contractedPayment = isset($data['contractedPayment']) ? (float)$data['contractedPayment'] : null;
        $this->regularPayment    = isset($data['regularPayment']) ? (float)$data['regularPayment'] : null;
        $this->status            = $data['status'] ?? 'active';
        $this->createdAt         = $data['createdAt'] ?? null;
        $this->loanLiabilityAccount  = $data['loanLiabilityAccount'] ?? null;
        $this->interestExpenseAccount= $data['interestExpenseAccount'] ?? null;
        $this->cashBankAccount       = $data['cashBankAccount'] ?? null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id'                => $this->id,
            'borrowerName'      => $this->borrowerName,
            'borrowerType'      => $this->borrowerType,
            'startDate'         => $this->startDate,
            'interestRate'      => $this->interestRate,
            'principal'         => $this->principal,
            'termYears'         => $this->termYears,
            'paymentsPerYear'   => $this->paymentsPerYear,
            'numberOfPayments'  => $this->numberOfPayments,
            'contractedPayment' => $this->contractedPayment,
            'regularPayment'    => $this->regularPayment,
            'status'            => $this->status,
            'createdAt'         => $this->createdAt,
            'loanLiabilityAccount'  => $this->loanLiabilityAccount,
            'interestExpenseAccount'=> $this->interestExpenseAccount,
            'cashBankAccount'       => $this->cashBankAccount,
        ];
    }
}
