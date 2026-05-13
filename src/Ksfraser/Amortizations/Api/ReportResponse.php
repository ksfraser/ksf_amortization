<?php
namespace Ksfraser\Amortizations\Api;

class ReportResponse {
    public $success;
    public $format;
    public $data;
    public $metadata;
    public $report;
    public $errors = [];
    public $timestamp;

    public function __construct($data = []) {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
        $this->timestamp = date('c');
    }

    public static function create(string $format, $data, array $metadata = []): self {
        $r = new self();
        $r->format   = $format;
        $r->data     = $data;
        $r->metadata = $metadata;
        return $r;
    }

    public function toArray(): array {
        return [
            'format'    => $this->format,
            'data'      => $this->data,
            'metadata'  => $this->metadata,
            'timestamp' => $this->timestamp,
        ];
    }
}
