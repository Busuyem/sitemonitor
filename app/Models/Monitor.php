<?php

namespace App\Models;

use App\Enums\MonitorStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Monitor extends Model
{
    protected $fillable = [
        'url',
        'check_interval',
        'threshold',
        'status',
        'last_checked_at',
        'uptime_percentage',
        'consecutive_failures',
    ];

    protected function casts(): array
    {
        return [
            'status' => MonitorStatus::class,
            'last_checked_at' => 'datetime',
            'uptime_percentage' => 'float',
            'check_interval' => 'integer',
            'threshold' => 'integer',
            'consecutive_failures' => 'integer',
        ];
    }

    public function checks(): HasMany
    {
        return $this->hasMany(MonitorCheck::class);
    }

    public function isDueForCheck(): bool
    {
        if ($this->last_checked_at === null) {
            return true;
        }

        return $this->last_checked_at
            ->copy()
            ->addMinutes($this->check_interval)
            ->lte(now());
    }

    public function scopeDueForCheck(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->whereNull('last_checked_at')
                ->orWhereRaw(self::dueForCheckExpression().' <= ?', [now()]);
        });
    }

    private static function dueForCheckExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "datetime(last_checked_at, '+' || check_interval || ' minutes')",
            'mysql' => 'DATE_ADD(last_checked_at, INTERVAL check_interval MINUTE)',
            'pgsql' => "last_checked_at + (check_interval * interval '1 minute')",
            default => "datetime(last_checked_at, '+' || check_interval || ' minutes')",
        };
    }
}
