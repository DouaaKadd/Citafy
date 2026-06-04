# Citafy

Appointment management with automatic WhatsApp reminders for independent physiotherapists, podiatrists and osteopaths.

> **Portfolio project.** Built end-to-end in 5 weeks of evenings to learn Inertia.js coming from a Laravel + Angular (separate SPA) background. Not a commercial product.

Live demo: _coming soon (Laravel Cloud deploy in progress)_

---

## Stack

- **Backend:** Laravel 12 · PHP 8.2
- **Frontend:** Inertia.js · Vue 3 (Composition API) · TailwindCSS
- **Auth:** Laravel Breeze (Vue preset)
- **Database:** SQLite (zero external deps; switch to Postgres/MySQL via `.env`)
- **Calendar:** FullCalendar 6
- **Build:** Vite
- **Deploy target:** Laravel Cloud

## What it does

- **Multi-tenant by user.** Each professional account is its own tenant via `resolveRouteBinding` scoped on `user_id`. No extra packages.
- **Patients & services CRUD** with search, pagination and color-coded service types.
- **Calendar view** with FullCalendar: drag & drop, resize, week/month/day views in Spanish locale.
- **Automatic reminders** scheduled 24h before each appointment via an `AppointmentObserver`. A console command (`reminders:dispatch`) processes pending reminders; the Laravel scheduler runs it every minute. WhatsApp delivery is **simulated** (the message payload is built and persisted, no real API call) — production integration with WhatsApp Business Cloud API is a documented next step.
- **Public patient portal** at `/c/{public_token}` (UUID) where the patient can confirm or cancel their appointment without logging in.

## Architecture decisions

See [CLAUDE.md](CLAUDE.md) for the rationale behind:

- Single-DB multi-tenancy (instead of tenant-per-DB or paid packages).
- Inertia.js over a separate REST API + SPA.
- WhatsApp simulation over real Business API for the portfolio MVP.
- SQLite over MySQL/Postgres for local development.

## Running it locally

Requirements: PHP 8.2+, Composer 2, Node 22, npm 10.

```bash
git clone https://github.com/DouaaKadd/Citafy.git
cd Citafy
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Then in two terminals:

```bash
php artisan serve            # http://localhost:8000
npm run dev                  # Vite dev server with HMR
```

Open [http://localhost:8000](http://localhost:8000) and register an account.

Optional — to let the reminder scheduler fire automatically every minute:

```bash
php artisan schedule:work
```

## Useful commands

- `php artisan reminders:dispatch --force` — force-process all pending reminders, ignoring `scheduled_for`. Used by the "Process pending now" button in the Reminders dashboard for the demo.

## Roadmap

- [x] Week 1 — Auth + landing page
- [x] Week 2 — Patients & services CRUD
- [x] Week 3 — Calendar with drag & drop
- [x] Week 4 — Reminders system + public patient portal
- [ ] Week 5 — Polish, demo seed data, screenshots, Laravel Cloud deploy

## License

MIT.
