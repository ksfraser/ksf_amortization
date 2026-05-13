<?php
namespace Ksfraser\Amortizations\Api;

class OriginationResponse {
    public $success;
    public $application;
    public $applicationId;
    public $status;
    public $approvedAmount;
    public $approvedRate;
    public $offerDetails;
    public $requiredDocuments;
    public $errors = [];
    public $timestamp;
    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        $this->timestamp = date('c');
    }

    public static function create(
        string $applicationId,
        string $status,
        float $approvedAmount,
        float $approvedRate,
        array $offerDetails,
        array $requiredDocuments
    ): self {
        $r = new self();
        $r->applicationId = $applicationId;
        $r->status = $status;
        $r->approvedAmount = $approvedAmount;
        $r->approvedRate = $approvedRate;
        $r->offerDetails = $offerDetails;
        $r->requiredDocuments = $requiredDocuments;
        return $r;
    }

    public function toArray(): array {
        return [
            'application_id' => $this->applicationId,
            'status' => $this->status,
            'approved_amount' => $this->approvedAmount,
            'approved_rate' => $this->approvedRate,
            'offer_details' => $this->offerDetails,
            'required_documents' => $this->requiredDocuments,
            'timestamp' => $this->timestamp,
        ];
    }
}
