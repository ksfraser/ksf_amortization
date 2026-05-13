<?php
namespace Ksfraser\Amortizations\Api;

class PortfolioResponse {
    public $success;
    public $portfolio;
    public $riskProfile;
    public $yield;
    public $performanceMetrics;
    public $errors = [];
    public $timestamp;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        $this->timestamp = date('c');
    }

    public static function create(array $portfolio, array $riskProfile, float $yield, array $performanceMetrics): self {
        $r = new self();
        $r->portfolio           = $portfolio;
        $r->riskProfile         = $riskProfile;
        $r->yield               = $yield;
        $r->performanceMetrics  = $performanceMetrics;
        return $r;
    }

    public function toArray(): array {
        return [
            'portfolio'           => $this->portfolio,
            'risk_profile'        => $this->riskProfile,
            'yield'               => $this->yield,
            'performance_metrics' => $this->performanceMetrics,
            'timestamp'           => $this->timestamp,
        ];
    }
}
