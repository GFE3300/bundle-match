# BundleMatch

A backend API that compares telecom bundles (devices, carrier plans, and contracts) to help users find the lowest total cost combination.

Telecom pricing is a genuinely combinatorial problem. A single device can be paired with hundreds of plans across multiple carriers, each with different upfront costs, monthly fees, contract lengths, and data allowances. Finding the cheapest option is not obvious, and the math compounds quickly once you add discounts and device promotions. That's what this project is designed to compute.

## Current status

Laravel application scaffolded with the core domain model in place. Four tables — carriers, devices, plans, and offers — with relationships and seed data.

The catalog can now be read through paginated API endpoints (`/api/carriers`, `/api/devices`, `/api/plans`, `/api/offers`).

The core feature—bundle comparison—is available via `/api/bundles`, which returns combinations of devices and plans sorted by the lowest total calculated cost.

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

## Background

I'm coming from Python and Django. I know what an ORM, a service layer, a migration, and a background job are — I just need to learn how Laravel expresses these concepts. That's the honest starting point.
