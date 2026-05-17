# Healthcare — Uptime Monitor API

## Requirements

- PHP 8.4+
- Composer
- A relational database (SQLite, MySQL, or PostgreSQL)

---

## Setup (first time)

### 1. Install dependencies

```bash
composer install
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
```

**Database** (SQLite default):

```env
DB_CONNECTION=sqlite
```

Create the SQLite file if it does not exist:

```bash
# Git Bash / macOS / Linux
touch database/database.sqlite
```

**Admin notifications** (required for alerts):

```env
ADMIN_EMAIL=admin@yourcompany.com
MAIL_MAILER=log
```

- `MAIL_MAILER=log` — emails are written to `storage/logs/laravel.log` (good for local testing).
- For real SMTP, set `MAIL_MAILER=smtp` and your mail host credentials.

**Queue** (checks run asynchronously):

```env
QUEUE_CONNECTION=database
```

### 3. Migrate

```bash
php artisan migrate
```

### 4. Start services (three terminals)

You need all three for automatic periodic checks:

| Terminal | Command | Purpose |
|----------|---------|---------|
| 1 | `php artisan serve` | API at http://localhost:8000 |
| 2 | `php artisan queue:work` | Processes check jobs |
| 3 | `php artisan schedule:work` | Runs `monitors:check` every minute |


## Testing guide

Base URL for all API calls:

```
http://localhost:8000/api
```

### Automated tests (quick sanity check)

```bash
composer test
```

Expected: all tests pass (13 tests).

---

### 1. Create a monitor

**Request**

```http
POST /api/monitors
Content-Type: application/json

{
  "url": "https://example.com",
  "check_interval": 5,
  "threshold": 3
}
```

**Expected:** `201 Created` with body shape:

```json
{
  "data": {
    "id": 1,
    "url": "https://example.com",
    "check_interval": 5,
    "threshold": 3,
    "status": "pending",
    "last_checked_at": null,
    "uptime_percentage": null,
    "created_at": "2026-05-13T10:00:00.000000Z"
  }
}
```

**Defaults** (omit optional fields):

```bash
curl -s -X POST http://localhost:8000/api/monitors \
  -H "Content-Type: application/json" \
  -d "{\"url\":\"https://httpbin.org/status/200\"}"
```

Uses `check_interval: 5`, `threshold: 3`.

---


### 2. List monitors

```bash
curl -s http://localhost:8000/api/monitors
```

**Expected:** `200 OK`

```json
{
  "data": [
    {
      "id": 1,
      "url": "https://example.com",
      "check_interval": 5,
      "threshold": 3,
      "status": "up",
      "last_checked_at": "2026-05-13T10:05:00.000000Z",
      "uptime_percentage": 99.5,
      "created_at": "2026-05-13T10:00:00.000000Z"
    }
  ]
}
```

`status` is one of: `pending`, `up`, `down`.

---

### 3. Run a check manually

After creating a monitor, trigger a check without waiting for the scheduler:

```bash
php artisan monitors:check
```

Ensure **queue worker** is running (`php artisan queue:work`), then list monitors again — `status`, `last_checked_at`, and `uptime_percentage` should update.

---

### 4. Check history

```bash
curl -s "http://localhost:8000/api/monitors/1/history?page=1&per_page=15"
```

**Expected:** `200 OK`

```json
{
  "data": [
    {
      "id": 2,
      "monitor_id": 1,
      "status_code": 500,
      "response_time_ms": 1200,
      "is_up": false,
      "checked_at": "2026-05-13T10:10:00.000000Z"
    },
    {
      "id": 1,
      "monitor_id": 1,
      "status_code": 200,
      "response_time_ms": 245,
      "is_up": true,
      "checked_at": "2026-05-13T10:05:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 2
  }
}
```

- Results are ordered by `checked_at` **descending** (newest first).
- `per_page` max: **100** (default **15**).

---


## API reference (summary)

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/monitors` | Register a URL |
| `GET` | `/api/monitors` | List all monitors |
| `GET` | `/api/monitors/{id}/history` | Paginated check history |

### POST body fields

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| `url` | string | Yes | Valid HTTP/HTTPS URL, unique |
| `check_interval` | integer | No | Default 5, min 1, max 60 (minutes) |
| `threshold` | integer | No | Default 3, min 1 (consecutive failures before `down`) |

---



## License

MIT (Laravel skeleton).
