# BundleMatch

A backend API that compares telecom bundles (devices, carrier plans, and contracts) to help users find the lowest total cost combination.

Telecom pricing is a genuinely combinatorial problem. A single device can be paired with hundreds of plans across multiple carriers, each with different upfront costs, monthly fees, contract lengths, and data allowances. Finding the cheapest option is not obvious, and the math compounds quickly once you add discounts and device promotions. That's what this project is designed to compute.

## Current status

**Day Zero — repository initialized, environment inspected, no application code yet.**

PHP and Composer are not installed locally. The next step is to set those up and scaffold a Laravel project.

## Intended direction (provisional)

- **Framework:** Laravel (PHP)
- **Database:** MariaDB
- **Cache / Queue backend:** Redis
- **Local dev environment:** Laravel Sail (Docker) — not yet configured
- **API style:** RESTful JSON

I'm coming from Python and Django. I know what an ORM, a service layer, a migration, and a background job are — I just need to learn how Laravel expresses these concepts. That's the honest starting point.

## Next step

Day One: install PHP and Composer, scaffold the Laravel application, add Sail with MariaDB and Redis, confirm a health check endpoint returns OK.
