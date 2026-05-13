<?php
namespace Ksfraser\Amortizations\Api;

class MarketResponse {
    public $success;
    public $marketData;
    public $marketRates;
    public $comparison;
    public $forecast;
    public $recommendations;
    public $errors = [];
    public $timestamp;
    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        $this->timestamp = date('c');
    }

    public static function create(array $marketRates, array $comparison, array $forecast, array $recommendations): self {
        $r = new self();
        $r->marketRates = $marketRates;
        $r->comparison = $comparison;
        $r->forecast = $forecast;
        $r->recommendations = $recommendations;
        return $r;
    }

    public function toArray(): array {
        return [
            'market_rates' => $this->marketRates,
            'comparison' => $this->comparison,
            'forecast' => $this->forecast,
            'recommendations' => $this->recommendations,
            'timestamp' => $this->timestamp,
        ];
    }
}
