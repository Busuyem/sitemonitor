The monitored site is down.

URL: {{ $monitor->url }}
Monitor ID: {{ $monitor->id }}
Status: {{ $monitor->status }}
Last checked: {{ $monitor->last_checked_at?->toIso8601String() ?? 'N/A' }}
