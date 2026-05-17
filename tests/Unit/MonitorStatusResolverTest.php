<?php

namespace Tests\Unit;

use App\Enums\MonitorStatus;
use App\Models\Monitor;
use App\Services\MonitorStatusResolver;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MonitorStatusResolverTest extends TestCase
{
    private MonitorStatusResolver $resolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->resolver = new MonitorStatusResolver;
    }

    #[DataProvider('statusResolutionProvider')]
    public function test_resolves_status(
        MonitorStatus $currentStatus,
        bool $isUp,
        int $consecutiveFailures,
        int $threshold,
        MonitorStatus $expected,
    ): void {
        $monitor = new Monitor([
            'status' => $currentStatus,
            'threshold' => $threshold,
            'consecutive_failures' => $consecutiveFailures,
        ]);

        $this->assertSame(
            $expected,
            $this->resolver->resolve($monitor, $isUp, $consecutiveFailures),
        );
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function statusResolutionProvider(): array
    {
        return [
            'successful check marks up' => [MonitorStatus::Pending, true, 0, 3, MonitorStatus::Up],
            'failures below threshold stay pending' => [MonitorStatus::Pending, false, 2, 3, MonitorStatus::Pending],
            'threshold reached marks down' => [MonitorStatus::Up, false, 3, 3, MonitorStatus::Down],
            'up monitor tolerates single failure' => [MonitorStatus::Up, false, 1, 3, MonitorStatus::Up],
            'down monitor stays down until recovery' => [MonitorStatus::Down, false, 5, 3, MonitorStatus::Down],
        ];
    }
}
