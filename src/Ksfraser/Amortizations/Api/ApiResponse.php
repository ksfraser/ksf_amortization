<?php
namespace Ksfraser\Amortizations\Api;

class ApiResponse {
	public bool $success;
	public string $message;
	public $data;
	public array $errors;
	public int $statusCode;
	public string $timestamp;

	private function __construct(bool $success, string $message, $data, array $errors, int $statusCode) {
		$this->success = $success;
		$this->message = $message;
		$this->data = $data;
		$this->errors = $errors;
		$this->statusCode = $statusCode;
		$this->timestamp = date('c');
	}

	public static function success($data = null, string $message = 'OK'): self {
		return new self(true, $message, $data, [], 200);
	}

	public static function error(string $message, array $errors = [], int $statusCode = 500): self {
		return new self(false, $message, null, $errors, $statusCode);
	}

	public static function validationError(array $errors): self {
		return new self(false, 'Validation failed', null, $errors, 422);
	}

	public static function notFound(string $message = 'Not found'): self {
		return new self(false, $message, null, [], 404);
	}

	public static function unauthorized(string $message = 'Unauthorized'): self {
		return new self(false, $message, null, [], 401);
	}

	public static function tooManyRequests(string $message = 'Too many requests'): self {
		return new self(false, $message, null, [], 429);
	}

	public static function created($data = null, string $message = 'Created'): self {
		$r = new self(true, $message, $data, [], 201);
		return $r;
	}

	public function toArray(): array {
		return [
			'success'    => $this->success,
			'message'    => $this->message,
			'data'       => $this->data,
			'errors'     => $this->errors,
			'statusCode' => $this->statusCode,
			'timestamp'  => $this->timestamp,
		];
	}

	public function toJson(): string {
		return json_encode($this->toArray());
	}
}
