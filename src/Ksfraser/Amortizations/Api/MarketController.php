<?php
namespace Ksfraser\Amortizations\Api;

class MarketController {
    public function getRates() {
        return ApiResponse::success([
            'mortgage_30_year' => 0.067,
            'mortgage_15_year' => 0.061,
            'prime_rate' => 0.0825,
        ], 'Market rates retrieved');
    }

    public function forecast($request) {
        $dto = MarketRequest::fromArray($request);
        return ApiResponse::success([
            'forecast' => [
                'direction' => 'increasing',
                'projected_rate' => ($dto->currentRate ?? 0.05) + ($dto->margin ?? 0),
            ],
        ], 'Forecast generated');
    }

    public function compareRates($request) {
        $dto = MarketRequest::fromArray($request);
        $competitors = $dto->competitorRates ?? [];
        sort($competitors);
        return ApiResponse::success([
            'competitiveness_rank' => count($competitors) + 1,
            'current_rate' => $dto->currentRate,
            'competitor_rates' => $competitors,
        ], 'Rates compared');
    }
}
