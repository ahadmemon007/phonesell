# Complete Database Architecture, Pages, and Catalog

This folder contains the complete 62-table database architecture for the Laravel mobile sell application.

## Included

- Laravel 13 project scaffold
- Complete 62-table database schema
- Users/customer profiles
- Addresses and serviceability
- Brands/models/variants
- Condition questions/options
- Versioned pricing rules
- Quotes and quote answers
- Orders/status history/items
- Pickup slots/reservations/agents
- Payment methods/payments
- Admin roles/permissions
- Audit logs
- Model relationships and casts
- Local development seeder
- Relationship/schema feature tests
- Executable MySQL schema file: `database.sql`
- Generated web page inventory: `routes/page_registry.php`
- Reusable public/admin page layout and generic page template
- Milestone 2 catalog discovery and search
- Catalog admin CRUD for brands, models, and variants
- SEO metadata for model pages
- Milestone 3 condition calculator
- Versioned server-side quote engine
- Quote answer persistence and quote result/expiry pages

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

To create the complete schema directly in MySQL:

```bash
mysql -u root -p < database.sql
```

The SQL file creates a database named `mobile_sell` and all 62 tables.

## Generated Web Pages

The application registers 368 unique web routes generated from the 371 public,
customer, checkout, authentication, and admin page entries in `pages.md`.

The route registry is stored in `routes/page_registry.php`. Routes use
`PageController` and reusable Blade templates in `resources/views/pages`.

Page routes include:

- Public catalog/search pages
- Sell calculator and quote pages
- Login/OTP/account pages
- Checkout and order pages
- Admin dashboard/catalog/pricing/order/pickup/finance/report pages
- Static, help, SEO, and error pages

Run `php artisan route:list` to inspect all generated routes.

## Milestone 2 - Catalog

Public catalog routes:

- `/sell-old-mobile-phone`
- `/sell-old-mobile-phone/brands`
- `/sell-old-mobile-phone/sell-{brand}`
- `/sell-old-mobile-phone/{model}`
- `/sell-old-mobile-phone/{model}/{variant}`
- `/search/suggestions`

Admin catalog routes:

- `/admin/catalog/brands`
- `/admin/catalog/models`
- `/admin/catalog/variants`

Catalog features include active/inactive filtering, popular/top-selling flags,
partial search, model variants, maximum prices, pagination, SEO fields,
server-side validation, and catalog CRUD.

## Milestone 3 - Condition Calculator

The calculator flow includes:

- Four-step condition questionnaire
- Session-based answer persistence
- Back navigation
- Server-side option validation
- Versioned pricing rule calculation
- Quote answer and price-breakdown storage
- Quote result and expired-quote pages
- Recalculate flow

## Local MySQL Fake Catalog

The project uses MySQL by default in `.env`. Run:

```bash
php artisan migrate:fresh
php artisan db:seed
```

The fake catalog seeder creates:

- 5 brands
- 12 models
- 24 variants
- Brand/model image URLs
- Popular/top-selling flags
- Demo prices and RAM/storage variants

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

## Validation

```bash
php artisan test
vendor/bin/pint --test
```

## Local Seed Accounts

The seeder creates:

- Admin: `9000000001`
- Customer: `9876543210`
- Password: `password`

These credentials are for local development only.

## Important Files

- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/migrations/2026_12_15_115324_create_milestone_one_domain_tables.php`
- `database/migrations/2026_12_15_123321_create_remaining_complete_database_tables.php`
- `database/seeders/MilestoneOneSeeder.php`
- `app/Models/`
- `tests/Feature/MilestoneOneSchemaTest.php`
- `tests/Feature/PageRoutesTest.php`
- `database.sql`
