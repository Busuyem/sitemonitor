<?php

namespace App\DTOs;

use App\Enums\MonitorStatus;

readonly class CreateMonitorData
{
    public function __construct(
        public string $url,
        public int $checkInterval = 5,
        public int $threshold = 3,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     */
    public static function fromValidated(array $validated): self
    {
        return new self(
            url: $validated['url'],
            checkInterval: (int) ($validated['check_interval'] ?? 5),
            threshold: (int) ($validated['threshold'] ?? 3),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toRepositoryAttributes(): array
    {
        return [
            'url' => $this->url,
            'check_interval' => $this->checkInterval,
            'threshold' => $this->threshold,
            'status' => MonitorStatus::Pending->value,
        ];
    }
}
