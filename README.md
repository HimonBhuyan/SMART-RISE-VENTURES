# Smart Rise Ventures Facility Management Private Limited

Official corporate website & Operations Portal built with **PHP 8.3 + Laravel 13 + Vite**.

- **Legal Entity:** SMART RISE VENTURES FACILITY MANAGEMENT PRIVATE LIMITED
- **CIN:** `U43303HR2026PTC147202` (ROC Haryana, Reg. `147202`)
- **Registered Office:** Ryan Enclave, Bhondsi, Badshahpur, Gurgaon, Haryana – 122102, India
- **Official Email:** `srv.facility2026@gmail.com`

## 9 Core Service Verticals

1. Integrated Facility Management
2. Housekeeping Services
3. Security Services
4. Technical Maintenance
5. Pantry & Cafeteria Management
6. Front Office Management
7. Deep Cleaning Services
8. Horticulture & Landscaping
9. Manpower Solutions

## Local Development

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

- Operations Portal: `/admin/inquiries` (default passcode: `SRV@2026`, configurable via `SRV_ADMIN_PASSCODE`).
- Run tests: `php artisan test`

## Deploying to Vercel

This repository is pre-configured for Vercel serverless PHP (`vercel-php@0.7.4`) via:
- `vercel.json` (Vite build command, `public` output directory, static asset routing, `/tmp` cache/view paths, cookie sessions, stderr logging)
- `api/index.php` (serverless entrypoint forwarding to `public/index.php` with `/tmp/database.sqlite` fallback)
- `.vercelignore`

### Required Vercel Environment Variables
1. `APP_KEY` — Generate locally with `php artisan key:generate --show` and paste into Vercel Project Settings → Environment Variables.
2. `SRV_ADMIN_PASSCODE` — Set a secure Operations Portal passcode (defaults to `SRV@2026` if omitted).
3. *(Recommended for persistent quote inquiries)* External database credentials (`DB_CONNECTION=pgsql` or `mysql` + `DB_URL=...`), since serverless `/tmp` SQLite resets on cold starts.
