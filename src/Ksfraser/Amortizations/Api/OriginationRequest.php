<?php
namespace Ksfraser\Amortizations\Api;

class OriginationRequest {
    public $applicantName;
    public $requestedAmount;
    public $purpose;
    public $principal;
    public $annualRate;
    public $months;
    public $applicationData;
    public $options;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public static function fromArray(array $data): self {
        $r = new self();
        $r->applicantName    = $data['applicant_name'] ?? null;
        $r->requestedAmount  = $data['requested_amount'] ?? null;
        $r->purpose          = $data['purpose'] ?? null;
        $r->principal        = $data['principal'] ?? null;
        $r->annualRate       = $data['annual_rate'] ?? null;
        $r->months           = $data['months'] ?? null;
        return $r;
    }

    public function validate(): array {
        $errors = [];
        if (empty($this->applicantName)) {
            $errors[] = 'applicant_name is required';
        }
        return $errors;
    }
}
