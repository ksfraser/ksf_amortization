<?php
namespace Ksfraser\Amortizations\Api;

class OriginationController {
    public function createApplication($request) {
        $dto = OriginationRequest::fromArray($request);
        $errors = $dto->validate();
        if (!empty($errors)) {
            return ApiResponse::validationError($errors);
        }

        return ApiResponse::created([
            'application_id' => 'APP-12345',
            'status' => 'pending_review',
            'requested_amount' => $dto->requestedAmount,
        ], 'Application created');
    }

    public function approve($applicationId, $request = []) {
        return ApiResponse::success([
            'application_id' => $applicationId,
            'status' => 'approved',
            'approved_amount' => $request['approved_amount'] ?? null,
            'approved_rate' => $request['approved_rate'] ?? null,
        ], 'Application approved');
    }

    public function reject($applicationId, $request = []) {
        return ApiResponse::success([
            'application_id' => $applicationId,
            'status' => 'rejected',
            'reason' => $request['reason'] ?? null,
        ], 'Application rejected');
    }
}
