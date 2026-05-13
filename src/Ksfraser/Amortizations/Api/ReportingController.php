<?php
namespace Ksfraser\Amortizations\Api;

class ReportingController {
    public function generate($request) {
        $dto = ReportRequest::fromArray($request);
        $errors = $dto->validate();
        if (!empty($errors)) {
            return ApiResponse::validationError($errors);
        }

        if ($dto->format === 'csv') {
            return ApiResponse::success([
                'format' => 'csv',
                'content' => "Principal,Annual Rate,Months\n{$dto->principal},{$dto->annualRate},{$dto->months}",
            ], 'Report generated');
        }

        return ApiResponse::success([
            'format' => $dto->format,
            'content' => [
                'principal' => $dto->principal,
                'annual_rate' => $dto->annualRate,
                'months' => $dto->months,
            ],
        ], 'Report generated');
    }

    public function generateCsv($request) {
        return $this->generate(array_merge($request, ['format' => 'csv']));
    }

    public function export($request) {
        return ApiResponse::success([
            'format' => $request['format'] ?? 'json',
            'exported' => true,
        ], 'Export completed');
    }
}
