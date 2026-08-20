# Boiyets Fitness Gym — Management System v2

Full-stack gym management system for Boiyets Fitness Gym. Handles member check-ins via QR turnstile scanning, a cash register (POS), trainer scheduling, workout/meal plan building, and basic analytics. Built for a single-location gym running on a local XAMPP setup.

**Stack:** Laravel 12 · Inertia.js + React 18 · Tailwind CSS · MySQL

---

## ⚠️ Demo Credentials — Do NOT Use in Production

The seeder creates test accounts so you can log in and poke around immediately. All passwords are `password`. **Don't deploy this seeder to anything public.** Create real admin accounts manually for production.

| Role | Email | Notes |
| :--- | :--- | :--- |
| Admin | `admin@gym.com` | Full access — POS, users, analytics, audit logs |
| Trainer | `alex@gym.com` | Has clients assigned, workout plans created |
| Trainer | `sarah@gym.com` | HIIT coach, fewer clients |
| Member | `john@gym.com` | Active membership, has workout history |
| Member | `emma@gym.com` | Active membership |
| Member | `david@gym.com` | Active membership |
| Member | `mark@gym.com` | **Expired** — use this to test turnstile rejection |

The login page has a quick-fill bar at the bottom for fast switching between accounts during demos.

---

## What It Does

**Member check-in/check-out** — Each member gets a QR code. They show it at the entrance, the turnstile scanner hits the API, and the system logs them in. If they scan again within 5 minutes, it ignores the duplicate (cooldown). After 5 minutes, it checks them out and records session duration. A cron job auto-closes anyone still "checked in" at 11:59 PM.

**Membership management** — Admin renews memberships from the dashboard. If the membership is still active, it extends from the current expiry date (not from today, so they don't lose days). Each renewal generates an invoice number like `INV-MEM-2026-0042`.

**Cash register (POS)** — Ring up protein shakes, gym towels, energy drinks, etc. Stock deduction is wrapped in a database transaction with row locking so two cashiers can't oversell the last item. Admin can void sales, which restores stock. Voided sales are excluded from revenue reports.

**Trainer tools** — Trainers see only their assigned clients. They build workout plans (exercises with sets/reps/rest) and meal plans (meals with portions/timing). Members view these from their own dashboard.

**Booking** — Members can check their trainer's available time slots and book coaching sessions. The system prevents double-booking on both sides (trainer can't have two clients at once, client can't book two trainers at once).

**Chat** — Direct messaging between members and trainers. Supports image/PDF attachments stored on the private disk (not publicly accessible). Currently syncs via polling every 4 seconds — WebSocket support (Laravel Reverb) is planned but not wired up yet.

**Analytics** — Revenue = membership payments + completed POS sales (voided excluded). Attendance stats with peak hour breakdown. Equipment maintenance cost tracking. All admin-only.

**CSV exports** — Admin can download POS sales logs, attendance records, and revenue breakdowns as CSV files for the accountant.

**PWA support** — Members can add the app to their phone's home screen. The QR code is cached locally so they can pull it up even without cell signal at the gym door. The actual check-in validation always hits the server — offline caching is just so the QR image renders on the phone screen.

---

## Setup

You need PHP 8.2+, Composer, Node 18+, and MySQL 8+.

```bash
# Install everything
composer install
npm install

# Environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials, then:

```sql
-- Create the databases
CREATE DATABASE gym_management_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE gym_management_v2_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
# Migrate and seed demo data
php artisan migrate:fresh --seed

# Storage symlink (for chat attachments)
php artisan storage:link

# Build frontend
npm run build
```

To run locally, open three terminals:

```bash
php artisan serve          # backend on :8000
npm run dev                # Vite HMR
php artisan schedule:work  # runs the midnight attendance auto-close
```

---

## Testing

119 tests, all Pest PHP. Runs against the `_testing` database.

```bash
php artisan test
```

Coverage includes: QR scan cooldown, expired member rejection, POS atomic stock deduction, void + stock restoral, revenue calculation accuracy, booking conflict detection, chat attachment authorization, RBAC enforcement across all roles, audit log immutability, rate limiting on login.

---

## Project Structure (Quick Reference)

```
app/
├── Console/Commands/     # AutoCloseAttendances (cron)
├── Http/Controllers/
│   ├── Admin/            # POS view, users, analytics, equipment, audit logs, CSV exports
│   ├── Api/              # JSON endpoints — attendance scan, POS, chat, bookings, etc.
│   ├── Client/           # QR pass, workouts, progress, booking portal
│   ├── Trainer/          # Client roster, workout/meal plan views, bookings
│   └── Chat/             # Chat page view
├── Models/               # 28 Eloquent models
├── Policies/             # 11 authorization policies
├── Observers/            # UserObserver (audit log triggers)
├── Listeners/            # Login/logout audit logging
└── Services/             # AnalyticsService (revenue/attendance calculations)

database/migrations/      # 31 files → 29 app tables + 6 framework tables
tests/Feature/            # 26 test files, 119 tests, 665 assertions
```

---

## Known Limitations / TODO

- **Chat uses polling, not WebSockets.** Laravel Reverb was spec'd but not installed because it needs a separate server process and a composer package (`laravel/reverb`). The 4-second polling works fine for a small gym but isn't ideal.
- **No email sending configured.** Mail driver is set to `log`. Password resets and notifications go to `storage/logs` instead of actual email.
- **Single-location only.** The schema assumes one gym. No multi-tenant support.
- **No payment gateway integration.** Everything is cash-only by design (matches how the actual gym operates).

---

## Deploying for Real

If you ever put this on a real server:

1. **Don't seed.** Run `php artisan migrate --force` only. Create admin accounts by hand or with a custom artisan command.
2. Set `APP_ENV=production`, `APP_DEBUG=false` in `.env`.
3. Use a real database password, not blank root.
4. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
5. Set up a cron entry for `php artisan schedule:run` (handles the midnight attendance auto-close).
