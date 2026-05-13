<?php
namespace Ksfraser\Amortizations\Api;

class LoanAnalysisRequest {
    public $principal;
    public $annualRate;
    public $months;
    public $monthlyIncome;
    public $creditScore;
    public $loanData;
    public $options;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public static function fromArray(array $data): self {
        $r = new self();
        $r->principal     = $data['principal'] ?? null;
        $r->annualRate    = $data['annual_rate'] ?? null;
        $r->months        = $data['months'] ?? null;
        $r->monthlyIncome = $data['monthly_income'] ?? null;
        $r->creditScore   = $data['credit_score'] ?? null;
        return $r;
    }

    public function validate(): array {
        $errors = [];
        if ($this->principal === null || $this->principal <= 0) {
            $errors[] = 'principal must be a positive number';
        }
        if ($this->annualRate === null || $this->annualRate <= 0) {
            $errors[] = 'annual_rate must be a positive number';
        }
        if ($this->months === null || $this->months <= 0) {
            $errors[] = 'months must be a positive number';
        }
        return $errors;
    }
}
