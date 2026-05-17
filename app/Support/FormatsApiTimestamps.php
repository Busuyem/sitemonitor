<?php

namespace App\Support;

use Carbon\CarbonInterface;
use DateTimeInterface;

trait FormatsApiTimestamps
{
    protected function formatApiTimestamp(?DateTimeInterface $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $utc = $value instanceof CarbonInterface
            ? $value->copy()->utc()
            : \Carbon\Carbon::parse($value)->utc();

        return $utc->format('Y-m-d\TH:i:s.u\Z');
    }
}
