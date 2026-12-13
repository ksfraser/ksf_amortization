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
 *
 * @BABOK Related: FR-AM-001-001 (loan register)
 */
class LoanDto
{
    /** @var int|null */
    public $id;
    /** @var string */
    public $borrowerName;
    /** @var string */
    public $loanName;
    /** @var string */
    public $loanNickname;
    /** @var string */
    public $borrowerType;
    /** @var string entity type: customer | supplier | employee | user | internal */
    public $entityType;
    /** @var string direction: entity_to_us | us_to_entity */
    public $borrowerDirection;
    /** @var string loan type: auto | mortgage | other */
    public $loanType;
    /** @var string interest method: simple | compound | mortgage_2x */
    public $interestMethod;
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
    /** @var string person / household member code (oldest=1, youngest=N) */
    public $personCode;
    /** @var int|null FK to household person table (age-ordered) */
    public $personId;
    /** @var float|null contracted payment override */
    public $contractedPayment;
    /** @var float calculated regular payment */
    public $regularPayment;
    /** @var string status: active | paid_off | closed */
    public $status;
    /** @var string|null created_at */
    public $createdAt;
    /** @var string registered account type: RESP, RRSP, TFSA, FHSP, RDSP, RRIF, other */
    public $registeredAccountType;
    /** @var string|null main GL for loan liability reduction (user-selected) */
    public $mainGlLiability;
    /** @var string|null main GL for interest expense (user-selected) */
    public $mainGlInterest;
    /** @var string|null main GL for cash/bank credit (user-selected) */
    public $mainGlCash;
    /** @var string|null calculated sub-account for liability */
    public $subAccountLiability;
    /** @var string|null calculated sub-account for interest */
    public $subAccountInterest;
    /** @var string|null calculated sub-account for cash/bank */
    public $subAccountCash;

    /**
 * @param array $data {
 *     @var int|null id
 *     @var string borrowerName
 *     @var string loanName
 *     @var string loanNickname
 *     @var string borrowerType
     *     @var string startDate
     *     @var float interestRate
     *     @var float principal
     *     @var int termYears
     *     @var int paymentsPerYear
     *     @var float|null contractedPayment
     *     @var string|null status
     *     @var string|null createdAt
     *     @var string|null registeredAccountType
 *     @var string|null personCode oldest-to-youngest ordering within household
 *     @var int|null personId FK to household person table
 *     @var string|null entityType customer | supplier | employee | user | internal
 *     @var string|null borrowerDirection entity_to_us | us_to_entity
 *     @var string|null loanType auto | mortgage | other
 *     @var string|null interestMethod simple | compound | mortgage_2x
 *     @var string|null mainGlLiability
 *     @var string|null mainGlInterest
 *     @var string|null mainGlCash
 *     @var string|null subAccountLiability
 *     @var string|null subAccountInterest
 *     @var string|null subAccountCash
 * }
     */
    public function __construct(array $data = [])
    {
        $this->id             = $data['id'] ?? null;
        $this->borrowerName   = $data['borrowerName'] ?? '';
        $this->loanName       = $data['loanName'] ?? '';
        $this->loanNickname   = $data['loanNickname'] ?? '';
        $this->borrowerType   = $data['borrowerType'] ?? 'other';
        $this->entityType     = $data['entityType'] ?? '';
        $this->borrowerDirection = $data['borrowerDirection'] ?? '';
        $this->loanType       = $data['loanType'] ?? 'other';
        $this->interestMethod = $data['interestMethod'] ?? 'simple';
        $this->startDate      = $data['startDate'] ?? '';
        $this->interestRate   = (float)($data['interestRate'] ?? 0.0);
        $this->principal      = (float)($data['principal'] ?? 0.0);
        $this->termYears      = (int)($data['termYears'] ?? 0);
        $this->paymentsPerYear= (int)($data['paymentsPerYear'] ?? 12);
        $this->numberOfPayments = $data['numberOfPayments'] ?? ($this->termYears * $this->paymentsPerYear);
        $this->personCode     = $data['personCode'] ?? '';
        $this->personId       = isset($data['personId']) ? (int)$data['personId'] : null;
        $this->contractedPayment = isset($data['contractedPayment']) ? (float)$data['contractedPayment'] : null;
        $this->regularPayment    = isset($data['regularPayment']) ? (float)$data['regularPayment'] : null;
        $this->status            = $data['status'] ?? 'active';
        $this->createdAt         = $data['createdAt'] ?? null;
        $this->registeredAccountType = $data['registeredAccountType'] ?? 'other';
        $this->mainGlLiability   = $data['mainGlLiability'] ?? null;
        $this->mainGlInterest    = $data['mainGlInterest'] ?? null;
        $this->mainGlCash        = $data['mainGlCash'] ?? null;
        $this->subAccountLiability = $data['subAccountLiability'] ?? null;
        $this->subAccountInterest  = $data['subAccountInterest'] ?? null;
        $this->subAccountCash      = $data['subAccountCash'] ?? null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id'                => $this->id,
            'borrowerName'      => $this->borrowerName,
            'loanName'          => $this->loanName,
            'loanNickname'      => $this->loanNickname,
            'borrowerType'      => $this->borrowerType,
            'entityType'        => $this->entityType,
            'borrowerDirection' => $this->borrowerDirection,
            'loanType'          => $this->loanType,
            'interestMethod'    => $this->interestMethod,
            'startDate'         => $this->startDate,
            'interestRate'      => $this->interestRate,
            'principal'         => $this->principal,
            'termYears'         => $this->termYears,
            'paymentsPerYear'   => $this->paymentsPerYear,
            'numberOfPayments'  => $this->numberOfPayments,
            'personCode'        => $this->personCode,
            'personId'          => $this->personId,
            'contractedPayment' => $this->contractedPayment,
            'regularPayment'    => $this->regularPayment,
            'status'            => $this->status,
            'createdAt'         => $this->createdAt,
            'registeredAccountType' => $this->registeredAccountType,
            'mainGlLiability'   => $this->mainGlLiability,
            'mainGlInterest'    => $this->mainGlInterest,
            'mainGlCash'        => $this->mainGlCash,
            'subAccountLiability' => $this->subAccountLiability,
            'subAccountInterest'  => $this->subAccountInterest,
            'subAccountCash'      => $this->subAccountCash,
        ];
    }
}
