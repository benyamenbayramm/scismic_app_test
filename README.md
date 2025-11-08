# Project README — Job Posting API (project-specific)

This section provides project-specific setup, testing, API route summary, and notes.

## Requirements

- Docker & Docker Compose (recommended)
- PHP 8.2 (CI)
- Composer

## Quick setup (Docker)

1. Start containers:

```bash
docker-compose up -d --build
```

2. Install dependencies (host or container):

```bash
composer install --no-interaction --prefer-dist --no-ansi
# or inside container
# docker-compose exec app composer install --no-interaction --prefer-dist --no-ansi
```

3. Bootstrapping:

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --force
```

4. Optional seeding:

```bash
php artisan db:seed --class=PostingSeeder
```

## Running tests

```bash
php artisan test
# or
vendor/bin/phpunit
```

Tip: for fast local testing you can use SQLite by setting `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` in `.env`.

## API Summary (routes/api.php)

Base path: /api

Public:

- POST /api/register — register (AuthController@register)
- POST /api/login — login (AuthController@login)
- POST /api/quick-login — helper quickLogin (AuthController@quickLogin)

Protected (Sanctum token required):

- GET /api/posting
- POST /api/posting
- GET /api/posting/{id}
- PUT/PATCH /api/posting/{id}
- DELETE /api/posting/{id}
- POST /api/logout

Use `Authorization: Bearer <token>` for protected routes.

## Environment variables (important ones)

- APP_NAME, APP_ENV, APP_KEY, APP_DEBUG, APP_URL
- DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

See `.env.example` in the repo for a minimal baseline.

## CI notes

- `.github/workflows/ci.yml` uses a MySQL service, caches Composer, waits for DB readiness, migrates DB, and runs `php artisan test`.

## Time spent & assumptions

- Time spent updating README & CI: ~15–25 minutes.
- Assumptions: API auth via Sanctum tokens; MySQL used in CI; PHPCS is non-fatal in CI to avoid failing runs for style only.

---