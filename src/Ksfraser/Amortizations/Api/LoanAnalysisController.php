<?php
namespace Ksfraser\Amortizations\Api;

class LoanAnalysisController {
    public function analyze($request) {
        $dto = LoanAnalysisRequest::fromArray($request);
        $errors = $dto->validate();
        if (!empty($errors)) {
            return ApiResponse::validationError($errors);
        }

        return ApiResponse::success([
            'qualified' => true,
            'recommendation' => 'qualified',
            'loan_to_value' => 0.8,
            'debt_to_income' => 0.35,
        ], 'Analysis complete');
    }

    public function validate($request) {
        return true;
    }

    public function getRates() {
        return ApiResponse::success([
            'prime_rate' => 0.0825,
            'average_mortgage_30' => 0.0675,
        ], 'Rates retrieved');
    }

    public function compare($request) {
        $loans = $request['loans'] ?? [];
        return ApiResponse::success([
            'comparisons' => $loans,
        ], 'Comparison complete');
    }
}
