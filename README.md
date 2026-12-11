# Student Management System

Mobile-responsive web app for registering students, marking attendance by scanning each student's QR code, and tracking monthly payments.

Built with **Laravel 13 (PHP 8.3)**, **MySQL** (SQLite for local development), **Blade + Tailwind CSS + Alpine.js**, and **html5-qrcode** for camera scanning.

## Roles

| Action | Admin | Super admin |
|---|:---:|:---:|
| Home page batch tiles; student list per batch (sort A-Z / Paid first / Unpaid first) and profiles | ✓ | ✓ |
| Register students with a batch (QR emailed to student + super admin) | ✓ | ✓ |
| Edit student personal info | ✓ | ✓ |
| Scan QR (marks attendance) and "Pay Now" for the current month | ✓ | ✓ |
| Change attendance / paid dates from the calendar | | ✓ |
| Remove students | | ✓ |
| Add / remove batches (only empty batches can be removed) | | ✓ |
| Add / edit / remove admins, reset an admin's password | | ✓ |
| Change own password | | ✓ |

## Business rules

- **Scanning** a QR always marks today's attendance (once per day). The popup then shows whether the current month is paid; if not, **Pay Now** / **Ignore**.
- **Students** must be unique by name + email (case-insensitive). The same email can be used by students with different names.
- **Passwords** are stored as one-way hashes and can never be displayed. The super admin uses *Reset password* on an admin's profile: a new password is shown once and emailed to the admin.
- **Paid / Unpaid** is calculated from the `payments` table for the current month, so every student becomes *Unpaid* automatically on the 1st.
- **Calendar colours**: red = paid date, green = attended. A day that is both shows red.
- **Emails** go to the affected student (or admin) with all super admins in CC: registration (with QR attachment), payment marked paid/unpaid, student removed, admin removed.
- **Retention**: the calendar shows `CALENDAR_MONTHS` months; records older than `RECORD_RETENTION_MONTHS` are deleted nightly. Set `RECORD_RETENTION_MONTHS=0` to keep history forever (e.g. when extending beyond 3 months later).

## Code map

| Area | Location |
|---|---|
| Routes and role restrictions | `routes/web.php` (`can:super-admin` group) |
| Attendance & payment rules | `app/Services/MembershipService.php` |
| All outgoing emails | `app/Services/Notifier.php`, `app/Mail/*`, `resources/views/mail/*` |
| QR generation | `app/Services/QrCodeService.php` |
| Calendar data | `app/Support/StudentCalendar.php`, `resources/views/components/attendance-calendar.blade.php` |
| QR scanner (browser) | `resources/js/scanner.js`, `resources/views/scan/index.blade.php` |
| Scheduled jobs (prune + email queue) | `routes/console.php` |
| App settings | `config/sms.php` |
| Tests | `tests/Feature/*` |

## Local development

Requirements: PHP 8.3+ (extensions: gd, intl, mbstring, openssl, pdo_sqlite/pdo_mysql, zip, fileinfo, curl), Composer, Node.js 20+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite          # Windows: New-Item database\database.sqlite
php artisan migrate
php artisan db:seed                     # creates the super admin from SUPER_ADMIN_* in .env
php artisan db:seed --class=DemoSeeder  # optional sample admin + students

npm run build                           # or `npm run dev` while editing views/JS
php artisan serve
```

Open http://localhost:8000 and log in with `SUPER_ADMIN_EMAIL` / `SUPER_ADMIN_PASSWORD`. The demo admin is `admin@example.com` / `password`.

With `MAIL_MAILER=log`, emails are written to `storage/logs/laravel.log`. To send real emails locally, fill in the SMTP settings described in `.env` and run `php artisan config:clear`.

Emails are sent in the background (`QUEUE_CONNECTION=database`). Locally, keep a worker running in a second terminal:

```bash
php artisan queue:work --tries=3 --timeout=120
```

In production the cron below processes the queue.

Run tests and the code-style check:

```bash
php artisan test
vendor/bin/pint
```

## Deployment checklist (hosting team)

1. **PHP 8.3+**, **MySQL 8**, Composer. Point the web server's document root to `public/`.
2. **HTTPS is required.** Browsers only allow camera access (QR scanning) on `https://`.
3. Create `.env` from `.env.example` and set at least:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain
   DB_CONNECTION=mysql
   DB_HOST=... DB_PORT=3306 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
   QUEUE_CONNECTION=database
   MAIL_MAILER=smtp
   MAIL_HOST=... MAIL_PORT=587 MAIL_USERNAME=... MAIL_PASSWORD=... MAIL_SCHEME=null
   MAIL_FROM_ADDRESS=no-reply@your-domain
   SUPER_ADMIN_NAME=... SUPER_ADMIN_EMAIL=... SUPER_ADMIN_PASSWORD=...
   ```
4. Install and build:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build        # or upload the built public/build folder
   php artisan key:generate       # first deploy only
   php artisan migrate --force
   php artisan db:seed --force    # first deploy only: creates the super admin
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
5. **One cron entry** (runs the email queue every minute and the nightly cleanup):
   ```
   * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
   ```
6. Make `storage/` and `bootstrap/cache/` writable by the web server.
7. Configure **SPF, DKIM and DMARC** DNS records for the sending domain so emails don't land in spam.
8. Schedule regular **MySQL backups**.
9. After the first login, the super admin should change the seeded password (user menu → Change password).
