# Real Estate CRM (Laravel 11)

Complete Real Estate CRM with Builder (Admin), Agent (Sales), and Customer roles.

## Features

**Builder:** Dashboard with stats, property/unit management, agent management, all leads, site visits, payments, commissions (with approval), documents, reports, settings.

**Agent:** Personal dashboard, lead management with timeline, follow-ups, site visits, browse properties, deals/booking tracking with payment schedule, performance & commission tracking, document upload.

**Customer:** Personal dashboard showing booking status, payment history, and ledger.

## Tech Stack
- PHP 8.2+, Laravel 11
- SQLite (default for quick start) or MySQL 8
- Tailwind CSS (CDN — no build step required)
- Alpine.js
- Blade templates

## Quick Start

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Setup database (SQLite is the default — no extra config needed)
touch database/database.sqlite

# For MySQL instead, edit .env:
#   DB_CONNECTION=mysql
#   DB_HOST=127.0.0.1
#   DB_DATABASE=realstate_crm
#   DB_USERNAME=root
#   DB_PASSWORD=your_password

# 4. Run migrations + seed demo data
php artisan migrate:fresh --seed

# 5. Create storage symlink
php artisan storage:link

# 6. Run server
php artisan serve
```

Open http://localhost:8000

## Demo Logins

| Role | Email | Password |
|------|-------|----------|
| Builder (Admin) | builder@demo.com | password |
| Agent (Sales) | agent@demo.com | password |
| Customer | customer@demo.com | password |

Other agents: `amit@demo.com`, `neha@demo.com`, `vikram@demo.com` (password: `password`)

The customer account (`customer@demo.com`) is linked to a seeded booking via matching `client_email` on the lead.

## Demo Data Included
- 1 builder, 4 agents, 1 customer
- 5 premium properties (Mumbai, Bangalore, Gurgaon, Pune)
- 60 units across 1BHK / 2BHK / 3BHK / 4BHK / Villa
- 32 leads at various pipeline stages
- Follow-ups, site visits, bookings, payment milestones
- Commissions (pending + approved)
- Activity timeline auto-logged

## Running Tests

```bash
php artisan test
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/Auth/
│   ├── Controllers/Builder/    # Builder-only controllers
│   ├── Controllers/Agent/      # Agent-only controllers
│   ├── Controllers/Customer/   # Customer-only controllers
│   └── Middleware/RoleMiddleware.php
└── Models/                     # All Eloquent models
database/
├── migrations/                 # All tables
└── seeders/DatabaseSeeder.php  # Demo data
resources/views/
├── layouts/builder.blade.php   # Purple sidebar
├── layouts/agent.blade.php     # Teal sidebar
├── layouts/customer.blade.php  # Indigo sidebar
├── auth/login.blade.php
├── builder/                    # All builder pages
├── agent/                      # All agent pages
└── customer/                   # Customer portal pages
routes/web.php                  # Role-protected routes
tests/                          # Feature tests
```

## Notes
- Tailwind is loaded via CDN for zero-build setup. For production, switch to the included Vite + Tailwind config (`npm install && npm run build`).
- File uploads stored in `storage/app/public/documents`.
- Booking numbers auto-generated (`BK20240115AB12C`).
- All lead actions auto-logged to `activities` table.
- Soft deletes enabled on critical tables.
- `paid_amount` on bookings is synced from paid payment records automatically.
