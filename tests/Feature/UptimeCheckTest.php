<?php

namespace Tests\Feature;

use App\Enums\MonitorStatus;
use App\Mail\MonitorDownMail;
use App\Mail\MonitorUpMail;
use App\Models\Monitor;
use App\Services\UptimeCheckService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class UptimeCheckTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['uptime.admin_email' => 'admin@example.com']);
    }

    public function test_marks_monitor_down_after_threshold_failures(): void
    {
        Mail::fake();

        $monitor = Monitor::query()->create([
            'url' => 'https://down.example.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Pending,
        ]);

        Http::fake([
            'https://down.example.com' => Http::response('', 500),
        ]);

        $service = app(UptimeCheckService::class);

        $service->check($monitor->fresh());
        $service->check($monitor->fresh());
        $service->check($monitor->fresh());

        $monitor->refresh();

        $this->assertSame(MonitorStatus::Down, $monitor->status);
        Mail::assertSent(MonitorDownMail::class, 1);
    }

    public function test_notifies_admin_when_monitor_recovers(): void
    {
        Mail::fake();

        $monitor = Monitor::query()->create([
            'url' => 'https://recover.example.com',
            'check_interval' => 5,
            'threshold' => 1,
            'status' => MonitorStatus::Down,
            'consecutive_failures' => 1,
        ]);

        Http::fake([
            'https://recover.example.com' => Http::response('', 200),
        ]);

        app(UptimeCheckService::class)->check($monitor->fresh());

        $monitor->refresh();

        $this->assertSame(MonitorStatus::Up, $monitor->status);
        Mail::assertSent(MonitorUpMail::class, 1);
    }

    public function test_records_connection_failure_with_zero_status_code(): void
    {
        $monitor = Monitor::query()->create([
            'url' => 'https://timeout.example.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Pending,
        ]);

        Http::fake(function () {
            throw new \Illuminate\Http\Client\ConnectionException('Connection timed out');
        });

        app(UptimeCheckService::class)->check($monitor->fresh());

        $this->assertDatabaseHas('monitor_checks', [
            'monitor_id' => $monitor->id,
            'status_code' => 0,
            'response_time_ms' => null,
            'is_up' => false,
        ]);
    }
}
