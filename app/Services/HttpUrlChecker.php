<?php

namespace App\Services;

use App\DTOs\UrlCheckResult;
use App\Interfaces\UrlCheckerInterface;
use Illuminate\Support\Facades\Http;

class HttpUrlChecker implements UrlCheckerInterface
{
    public function check(string $url): UrlCheckResult
    {
        $timeout = (int) config('uptime.check_timeout_seconds', 30);

        try {
            $startedAt = microtime(true);

            $response = Http::timeout($timeout)
                ->withOptions(['allow_redirects' => true])
                ->get($url);

            $responseTimeMs = (int) round((microtime(true) - $startedAt) * 1000);

            return UrlCheckResult::fromHttpResponse(
                statusCode: $response->status(),
                responseTimeMs: $responseTimeMs,
            );
        } catch (\Throwable) {
            return UrlCheckResult::connectionFailed();
        }
    }
}
