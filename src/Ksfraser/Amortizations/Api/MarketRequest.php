<?php
namespace Ksfraser\Amortizations\Api;

class MarketRequest {
    public $currentRate;
    public $margin;
    public $competitorRates;
    public $marketData;
    public $options;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    public static function fromArray(array $data): self {
        $r = new self();
        $r->currentRate      = $data['current_rate'] ?? null;
        $r->margin           = $data['margin'] ?? null;
        $r->competitorRates  = $data['competitor_rates'] ?? [];
        return $r;
    }

    public function validate(): array {
        return [];
    }
}
