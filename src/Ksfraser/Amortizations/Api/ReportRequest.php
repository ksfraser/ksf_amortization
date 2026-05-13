<?php
namespace Ksfraser\Amortizations\Api;

class ReportRequest {
    public $principal;
    public $annualRate;
    public $months;
    public $format;
    public $reportType;
    public $parameters;

    private static array $validFormats = ['json', 'csv', 'pdf'];

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public static function fromArray(array $data): self {
        $r = new self();
        $r->principal  = $data['principal'] ?? null;
        $r->annualRate = $data['annual_rate'] ?? null;
        $r->months     = $data['months'] ?? null;
        $format = $data['format'] ?? 'json';
        $r->format = in_array($format, self::$validFormats, true) ? $format : 'json';
        return $r;
    }

    public function validate(): array {
        $errors = [];
        if ($this->principal === null || $this->principal <= 0) {
            $errors[] = 'principal must be positive';
        }
        if ($this->annualRate === null || $this->annualRate <= 0) {
            $errors[] = 'annual_rate must be positive';
        }
        if ($this->months === null || $this->months <= 0) {
            $errors[] = 'months must be positive';
        }
        return $errors;
    }
}
