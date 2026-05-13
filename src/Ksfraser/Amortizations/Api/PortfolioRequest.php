<?php
namespace Ksfraser\Amortizations\Api;

class PortfolioRequest {
    public $loanIds;
    public $name;
    public $portfolioData;
    public $options;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public static function fromArray(array $data): self {
        $r = new self();
        $r->loanIds = $data['loan_ids'] ?? [];
        $r->name    = $data['name'] ?? null;
        return $r;
    }

    public function validate(): array {
        $errors = [];
        if (empty($this->loanIds)) {
            $errors[] = 'loan_ids must not be empty';
        }
        return $errors;
    }
}
