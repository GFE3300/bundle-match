# BundleMatch

[![CI](https://github.com/GFE3300/bundle-match/actions/workflows/ci.yml/badge.svg)](https://github.com/GFE3300/bundle-match/actions/workflows/ci.yml)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MariaDB](https://img.shields.io/badge/MariaDB-Database-003545?logo=mariadb&logoColor=white)](https://mariadb.org)
[![Redis](https://img.shields.io/badge/Redis-Cache%20%26%20Queue-DC382D?logo=redis&logoColor=white)](https://redis.io)
[![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?logo=docker&logoColor=white)](https://www.docker.com)
[![Vite](https://img.shields.io/badge/Vite-Build%20Tool-646CFF?logo=vite&logoColor=white)](https://vite.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-UI-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Laravel Sanctum](https://img.shields.io/badge/Laravel%20Sanctum-API%20Auth-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/docs/sanctum)

A backend API that compares telecom bundles (devices, carrier plans, and contracts) to help users find the lowest total cost combination.

Telecom pricing is a genuinely combinatorial problem. A single device can be paired with hundreds of plans across multiple carriers, each with different upfront costs, monthly fees, contract lengths, and data allowances. Finding the cheapest option is not obvious, and the math compounds quickly once you add discounts and device promotions. That's what this project is designed to compute.

## Current status

Laravel application scaffolded with the core domain model in place. Four tables — carriers, devices, plans, and offers — with relationships and seed data.

The catalog can be read via paginated API endpoints (`GET /api/carriers`, `/api/devices`, `/api/plans`, `/api/offers`).

The core feature—bundle comparison—is available via `GET /api/bundles`. It supports sorting and filtering combinations of devices and plans.

Catalog mutations (`POST`, `PUT`, `DELETE` to the endpoints) require authentication. We use Laravel Sanctum for API tokens, and access is restricted exclusively to Admin users.

### Comparison API

The `GET /api/bundles` endpoint accepts the following query parameters:

- `brand`: filter by device brand
- `condition`: `new` or `refurbished`
- `min_data_gb`: minimum plan data
- `max_monthly_price_cents`: maximum monthly cost of the plan
- `contract_months`: 12 or 24
- `sort`: `total_cost`, `monthly_price`, `upfront_cost`
- `direction`: `asc` or `desc`

#### Caching and Performance

The bundle comparison results are aggressively cached in Redis for high performance.

- The cache key is deterministically generated from all query parameters and pagination state, regardless of order.
- Targeted invalidation is handled by Model Observers. If any catalog price or characteristic (device retail price, plan data gb, etc.) changes, the comparison caches are explicitly flushed without dropping unrelated calculation caches.

#### Background Processing

A nightly maintenance job (`RebuildOfferPriceIndex`) runs via Laravel's Scheduler to globally recalculate and refresh the denormalized Offer pricing indices across the entire catalog.

- The job handles batch processing in chunks to stay within memory limits.
- The job is dispatched onto the Redis queue; it requires a persistent worker process (`php artisan queue:work`) to consume the jobs. Note that defining the schedule does not start the worker.
- The recalculation routine is strictly idempotent, guaranteeing correct database states and cache invalidations even if the job fails and is retried.

## Local Development

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` (ensure `WWWUSER` and `WWWGROUP` match your user ID if using Sail on Linux/WSL)
4. Start the application via Laravel Sail: `./vendor/bin/sail up -d` (or `docker compose up -d`)
5. Run migrations and seed the catalog: `sail artisan migrate:fresh --seed`
6. Access the API at `http://localhost/api/bundles`

## Stack

- **Framework:** Laravel (PHP 8.4)
- **Database:** MariaDB
- **Cache / Queue backend:** Redis
- **Local dev environment:** Laravel Sail (Docker)
- **API style:** RESTful JSON (planned)

## Getting started

```bash
# Clone and install
composer install
cp .env.example .env
php artisan key:generate

# Start containers
./vendor/bin/sail up -d

# Run migrations and seed
./vendor/bin/sail artisan migrate --seed
```
