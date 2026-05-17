<?php

namespace App\DTOs;

readonly class UrlCheckResult
{
    public function __construct(
        public int $statusCode,
        public ?int $responseTimeMs,
        public bool $isUp,
    ) {}

    public static function fromHttpResponse(int $statusCode, int $responseTimeMs): self
    {
        return new self(
            statusCode: $statusCode,
            responseTimeMs: $responseTimeMs,
            isUp: self::isSuccessfulStatusCode($statusCode),
        );
    }

    public static function connectionFailed(): self
    {
        return new self(
            statusCode: 0,
            responseTimeMs: null,
            isUp: false,
        );
    }

    public static function isSuccessfulStatusCode(int $statusCode): bool
    {
        return $statusCode >= 200 && $statusCode < 400;
    }
}
