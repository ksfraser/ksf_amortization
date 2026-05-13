<?php
namespace Ksfraser\Amortizations\Api;

class LoanAnalysisResponse {
    public $success;
    public $analysis;
    public $errors = [];
    public $timestamp;
    public $qualified;
    public $recommendation;
    public $loanToValue;
    public $debtToIncome;
    public $creditAnalysis;
    public $riskFactors;
    public $maxLoanAmount;
    public $preApproved;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        $this->timestamp = date('c');
    }

    public static function create(
        bool $qualified,
        string $recommendation,
        float $loanToValue,
        float $debtToIncome,
        array $creditAnalysis,
        array $riskFactors,
        float $maxLoanAmount,
        bool $preApproved
    ): self {
        $r = new self();
        $r->qualified       = $qualified;
        $r->recommendation  = $recommendation;
        $r->loanToValue     = $loanToValue;
        $r->debtToIncome    = $debtToIncome;
        $r->creditAnalysis  = $creditAnalysis;
        $r->riskFactors     = $riskFactors;
        $r->maxLoanAmount   = $maxLoanAmount;
        $r->preApproved     = $preApproved;
        return $r;
    }

    public function toArray(): array {
        return [
            'qualified'       => $this->qualified,
            'recommendation'  => $this->recommendation,
            'loan_to_value'   => $this->loanToValue,
            'debt_to_income'  => $this->debtToIncome,
            'credit_analysis' => $this->creditAnalysis,
            'risk_factors'    => $this->riskFactors,
            'max_loan_amount' => $this->maxLoanAmount,
            'pre_approved'    => $this->preApproved,
            'timestamp'       => $this->timestamp,
        ];
    }
}
