<?php

namespace Tests\Unit;

use App\DTOs\UrlCheckResult;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UrlCheckResultTest extends TestCase
{
    #[DataProvider('successfulStatusCodesProvider')]
    public function test_treats_2xx_and_3xx_as_up(int $statusCode): void
    {
        $this->assertTrue(UrlCheckResult::isSuccessfulStatusCode($statusCode));
    }

    #[DataProvider('failedStatusCodesProvider')]
    public function test_treats_other_codes_as_not_up(int $statusCode): void
    {
        $this->assertFalse(UrlCheckResult::isSuccessfulStatusCode($statusCode));
    }

    public function test_connection_failed_result(): void
    {
        $result = UrlCheckResult::connectionFailed();

        $this->assertSame(0, $result->statusCode);
        $this->assertNull($result->responseTimeMs);
        $this->assertFalse($result->isUp);
    }

    /**
     * @return array<string, array<int, int>>
     */
    public static function successfulStatusCodesProvider(): array
    {
        return [
            '200' => [200],
            '301' => [301],
            '399' => [399],
        ];
    }

    /**
     * @return array<string, array<int, int>>
     */
    public static function failedStatusCodesProvider(): array
    {
        return [
            '199' => [199],
            '400' => [400],
            '500' => [500],
        ];
    }
}
