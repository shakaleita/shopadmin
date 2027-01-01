# ShopAdmin


![ShopAdmin — documented workflow diagram](docs/portfolio-cover.svg)


[العربية](README.ar.md) · English edition

<!-- DS9-discovery -->
**E-commerce admin dashboard and order management — source code and local demo.**

Product catalogue, order tracking and fulfilment status. Explore the documented setup, workflow and scope before adapting it; local portfolio MVP, not a hosted production service.
<!-- /DS9-discovery -->

<!-- DS9-visitor-intro -->
**A storefront is only as useful as the operations behind it.**

Explore the product catalogue, orders and fulfilment status in a local retail administration demo.

[Explore the demo instructions](#local-development) · [Source ZIP](https://github.com/shakaleita/shopadmin/archive/refs/heads/main.zip) · [DS9 engineering portfolio](https://github.com/shakaleita)

**Start with synthetic data on your own machine.** Read the setup and security limitations below before running or adapting the software. If the project is useful, star the repository and share a reproducible suggestion for improvement.
<!-- /DS9-visitor-intro -->


**Commerce / Fulfilment** · PHP · Laravel · MySQL · Portfolio case study

> E-commerce administration dashboard for catalogue products, customer orders and fulfilment statuses.

### At a glance

| | |
| --- | --- |
| **Core workflow** | Catalogue → orders → fulfilment status |
| **Highlights** | Snapshot order lines, price-in-cents totals, status transition rules |
| **Persistence** | MySQL with Eloquent migrations |
| **Maturity** | Functional portfolio MVP — not production hardened |


## Engineering edition: measurable behaviour

- **Live read-only reporting:** `GET /api/insights` derives aggregates from stored business data (not hard-coded numbers).
- **Review path:** [Five-minute walkthrough](docs/DEMO.md) · [API reference](docs/API.md) · [Engineering decisions](docs/ENGINEERING.md).
- **License:** MIT. **Operational maturity:** local educational MVP, not an internet-facing production service.
- **Laravel CI:** validates feature tests with an ephemeral SQLite database; local setup is documented using MySQL.

## Product capabilities

- Add products with prices in integer cents
- Create orders with product quantities and calculated totals
- Move orders through pending, processing, shipped, delivered or cancelled
- Browse order history in a Blade dashboard

## Architecture

```mermaid
flowchart LR
  UI[Responsive web UI] --> API[Domain-specific routes]
  API --> VAL[Validation & workflows]
  VAL --> DB[Relational database]
```

### Design decisions

- **Domain-specific modelling:** the entities and routes reflect a real commerce / fulfilment workflow rather than generic records.
- **Portable setup:** the application can be run locally with documented tooling; no paid external API keys are required.
- **Explicit boundaries:** this is a demonstrable MVP. Auth, tenancy, logging, scalability and operational security need additional engineering before production use.

## Local development

Requirements: PHP 8.2+, Composer, running MySQL server, an empty MySQL database and credentials.

```bash
composer install
cp .env.example .env # On Windows: copy .env.example .env
php artisan key:generate
# Edit .env: DB_DATABASE, DB_USERNAME and DB_PASSWORD
php artisan migrate
php artisan serve
```
Visit http://127.0.0.1:8000.

This repository includes a Laravel application skeleton and project-specific routes, models, migrations and Blade views. Composer creates `vendor/`; no vendored dependencies or private credentials are stored.

## Tests

```bash
composer install
php artisan test
```

The GitHub Actions workflow runs Laravel feature tests with SQLite. These tests cover representative workflows and validations; they do not imply comprehensive security or load testing.

## API and UX

The project provides a browser-based demo using Laravel Blade and form-backed actions. See the application source for concrete endpoints. No hosted demo is claimed.

## Roadmap

- Returns handling; inventory reservation.
- Authentication, authorisation, secure secrets management, and deployment configuration.
- Database migrations and backups where not already available, along with comprehensive accessibility and end-to-end testing.

## Security and scope

Local demonstration only; do not deploy publicly with real customer data as-is. The `.env.example` documents configuration; do not commit `.env`, credential files, database files, or third-party API keys. See [SECURITY.md](SECURITY.md).

## Project maintenance

- [CONTRIBUTING.md](CONTRIBUTING.md) — development conventions and review expectations
- [.github/workflows/checks.yml](.github/workflows/checks.yml) — automated checks
- [CHANGELOG.md](CHANGELOG.md) — release notes


## SQLite recovery lab

The repository includes a standalone Python 3 utility for verifying an existing SQLite database and creating a separate verified copy.

```bash
python tools/sqlite_recovery.py verify /path/to/database.sqlite
python tools/sqlite_recovery.py snapshot /path/to/database.sqlite /path/to/new-backup.sqlite
python tools/sqlite_recovery.py self-test
```

Snapshot destinations must support hard links (for example, NTFS or ext4). The tool flushes a verified staging file before publishing the new filename. If publication fails, use a compatible local volume and retry with a fresh name.

**Stop the application and all database writers first.** Use a trusted, local, ordinary SQLite file; the tool refuses WAL, SHM and rollback-journal sidecars. Never delete those files manually to make a check pass. The destination must be a new filename in an existing directory. Keep copies private: they may include credentials, sessions and other data. The utility checks SQLite structure, declared foreign keys and the copied file's SHA-256. It does not establish application-level recoverability, encrypt data or replace a database-specific restore drill. If a copy fails, do not use its partial output. For MySQL or another database engine use its supported backup tools instead. [Recovery CI](.github/workflows/sqlite-recovery.yml).

