<?php

namespace Tests\Feature;

use App\Enums\MonitorStatus;
use App\Models\Monitor;
use App\Models\MonitorCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_monitor(): void
    {
        $response = $this->postJson('/api/monitors', [
            'url' => 'https://example.com',
            'check_interval' => 5,
            'threshold' => 3,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.url', 'https://example.com')
            ->assertJsonPath('data.check_interval', 5)
            ->assertJsonPath('data.threshold', 3)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.last_checked_at', null)
            ->assertJsonPath('data.uptime_percentage', null)
            ->assertJsonStructure(['data' => ['id', 'created_at']]);
    }

    public function test_create_monitor_applies_defaults(): void
    {
        $response = $this->postJson('/api/monitors', [
            'url' => 'https://example.org',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.check_interval', 5)
            ->assertJsonPath('data.threshold', 3);
    }

    public function test_create_monitor_requires_url(): void
    {
        $response = $this->postJson('/api/monitors', []);

        $response->assertUnprocessable()
            ->assertJsonPath('message', 'The url field is required.')
            ->assertJsonPath('errors.url', ['The url field is required.']);
    }

    public function test_create_monitor_rejects_duplicate_url(): void
    {
        Monitor::query()->create([
            'url' => 'https://duplicate.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Pending,
        ]);

        $response = $this->postJson('/api/monitors', [
            'url' => 'https://duplicate.com',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['url']);
    }

    public function test_can_list_monitors(): void
    {
        Monitor::query()->create([
            'url' => 'https://example.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Up,
            'last_checked_at' => now(),
            'uptime_percentage' => 99.5,
        ]);

        $response = $this->getJson('/api/monitors');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'up')
            ->assertJsonPath('data.0.uptime_percentage', 99.5);
    }

    public function test_can_fetch_monitor_history(): void
    {
        $monitor = Monitor::query()->create([
            'url' => 'https://example.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Up,
        ]);

        MonitorCheck::query()->create([
            'monitor_id' => $monitor->id,
            'status_code' => 200,
            'response_time_ms' => 245,
            'is_up' => true,
            'checked_at' => now()->subMinutes(5),
        ]);

        MonitorCheck::query()->create([
            'monitor_id' => $monitor->id,
            'status_code' => 500,
            'response_time_ms' => 1200,
            'is_up' => false,
            'checked_at' => now(),
        ]);

        $response = $this->getJson("/api/monitors/{$monitor->id}/history");

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.is_up', false)
            ->assertJsonPath('data.1.is_up', true)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 15)
            ->assertJsonPath('meta.total', 2);
    }

    public function test_history_returns_404_for_missing_monitor(): void
    {
        $response = $this->getJson('/api/monitors/999/history');

        $response->assertNotFound()
            ->assertJsonPath('message', 'Monitor not found.');
    }

    public function test_history_respects_per_page(): void
    {
        $monitor = Monitor::query()->create([
            'url' => 'https://example.com',
            'check_interval' => 5,
            'threshold' => 3,
            'status' => MonitorStatus::Up,
        ]);

        for ($i = 0; $i < 3; $i++) {
            MonitorCheck::query()->create([
                'monitor_id' => $monitor->id,
                'status_code' => 200,
                'response_time_ms' => 100,
                'is_up' => true,
                'checked_at' => now()->subMinutes($i),
            ]);
        }

        $response = $this->getJson("/api/monitors/{$monitor->id}/history?per_page=2");

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 3);
    }
}
