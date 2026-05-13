<?php
namespace Ksfraser\Amortizations\Api;

class PortfolioController {
    public function analyze($request) {
        $dto = PortfolioRequest::fromArray($request);
        $errors = $dto->validate();
        if (!empty($errors)) {
            return ApiResponse::validationError($errors);
        }

        return ApiResponse::success([
            'portfolio' => [
                'name' => $dto->name,
                'loan_ids' => $dto->loanIds,
            ],
        ], 'Portfolio analyzed');
    }

    public function retrieve($request) {
        return ApiResponse::success([
            'portfolio_id' => $request,
            'name' => 'Sample Portfolio',
        ], 'Portfolio retrieved');
    }

    public function getYield($request) {
        return ApiResponse::success([
            'portfolio_id' => $request,
            'total_yield' => 0.055,
        ], 'Yield calculated');
    }
}
