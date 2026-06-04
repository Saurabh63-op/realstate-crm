# Real Estate CRM (Laravel 11)

Complete Real Estate CRM with Builder (Admin) and Agent (Sales) roles.

## Features

**Builder:** Dashboard with stats, property/unit management, agent management, all leads, site visits, payments, commissions (with approval), documents, reports, settings.

**Agent:** Personal dashboard, lead management with timeline, follow-ups, site visits, browse properties, deals/booking tracking with payment schedule, performance & commission tracking, document upload.

## Tech Stack
- PHP 8.2+, Laravel 11
- MySQL 8 (or SQLite for quick start)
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

# 3. Setup database (edit .env with your MySQL creds)
#    Or use SQLite quickly:
#    Set DB_CONNECTION=sqlite and: touch database/database.sqlite

# 4. Run migrations + seed demo data
php artisan migrate --seed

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

Other agents: `amit@demo.com`, `neha@demo.com`, `vikram@demo.com` (password: `password`)

## Demo Data Included
- 1 builder, 4 agents
- 5 premium properties (Mumbai, Bangalore, Gurgaon, Pune)
- ~60 units across 1BHK / 2BHK / 3BHK / 4BHK / Villa
- 32 leads at various pipeline stages
- Follow-ups, site visits, bookings, payment milestones
- Commissions (pending + approved)
- Activity timeline auto-logged

## Project Structure

```
app/
├── Http/
│   ├── Controllers/Auth/
│   ├── Controllers/Builder/    # Builder-only controllers
│   ├── Controllers/Agent/      # Agent-only controllers
│   └── Middleware/RoleMiddleware.php
└── Models/                     # All 12 Eloquent models
database/
├── migrations/                 # All 12 tables
└── seeders/DatabaseSeeder.php  # Demo data
resources/views/
├── layouts/builder.blade.php   # Purple sidebar
├── layouts/agent.blade.php     # Teal sidebar
├── auth/login.blade.php
├── builder/                    # All builder pages
└── agent/                      # All agent pages
routes/web.php                  # Role-protected routes
```

## Notes
- Tailwind is loaded via CDN for zero-build setup. For production, switch to the included Vite + Tailwind config (`npm install && npm run build`).
- File uploads stored in `storage/app/public/documents`.
- Booking numbers auto-generated (`BK20240115AB12C`).
- All lead actions auto-logged to `activities` table.
- Soft deletes enabled on critical tables.
