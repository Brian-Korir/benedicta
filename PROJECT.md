# Benedicta — School Management System (Kenya · CBC/CBE)

A mobile-first, installable-PWA school OS for Kenyan schools (PP1 → Senior School), built with **Laravel 12 · PHP 8.2 · Livewire 3 · Tailwind 4 · Vite 7 · MariaDB 10.4**.

> **Status:** Active prototype. The admissions, finance/M-Pesa, teacher and parent/student modules are **real and database-backed** with authentication, role checks and isolation tests. Some back-office areas (expenses, timetable authoring UI, teacher inbox) are seeded/data-ready with UI to follow.

---

## Run it

```powershell
# This machine: PHP lives in C:\xampp\php (not on PATH); MariaDB runs on port 3307.
# Start MySQL from XAMPP Control Panel, then:
.\serve.bat
#   or:  $env:Path = "C:\xampp\php;C:\xampp\mysql\bin;$env:Path"; php artisan serve --host=127.0.0.1 --port=8000
```

Open **http://127.0.0.1:8000**.

Fresh setup / reset demo data:

```powershell
$env:Path = "C:\xampp\php;C:\xampp\mysql\bin;$env:Path"
php composer.phar install      # if vendor/ missing
npm install && npm run build   # if node_modules/ or public/build missing
php artisan migrate:fresh --seed
```

### Demo accounts (password: `password`)

| Role | Email | Lands on |
|---|---|---|
| Admin | `admin@benedicta.sc.ke` | `/admin` |
| Bursar | `bursar@benedicta.sc.ke` | `/finance` |
| Teacher (Mr Brian Kiprop) | `teacher@benedicta.sc.ke` | `/teacher` |
| Parent (David Mwangi) | `parent@benedicta.sc.ke` | `/parent` |
| Student (Brian Mwangi) | `student@benedicta.sc.ke` | `/student` |

The login page has one-tap fill buttons for each.

---

## What is built

### 1. Admissions, learners & families (`/students`, `/families`, `/classes`, `/transfers`, `/data`)
- Learner admission with CBC grade/class placement, guardian capture and **sibling linking by shared guardian phone**.
- Learner register with search + class/status filters, learner profile (guardian, siblings, transfer history).
- Families page: guardian cards with all children, link-any-learner-to-guardian, add guardian.
- Classes & streams CRUD (grade/stream/teacher/room/capacity).
- Transfers: internal class moves, outgoing/incoming, with history.
- **Bulk Excel/CSV import** (header-variant mapping, per-row validation, upsert by admission no./UPI, guardian auto-link) and **KEMIS/NEMIS learner export** with data-quality flags (`MISSING_UPI`, `MISSING_BIRTH_CERT`, `DUPLICATE_*`, `MISSING_GUARDIAN_PHONE`, `NO_CLASS_ASSIGNED`).

### 2. Finance (`/finance`)
- **Fee structures per grade + term** with multiple billable items and auto totals.
- **Bulk idempotent invoicing** from structures (one invoice per learner/year/term; already-billed skipped).
- Invoice detail with line items, totals, paid/credit/balance and payment history.
- **Payments & printable receipts** (cash/M-Pesa/bank/cheque) with FIFO allocation across invoices; balances recomputed from allocations + credit notes.
- **Bursaries** (NG-CDF/sponsor/school) auto-distributed FIFO across open invoices as credit notes.
- **Audit log** (`/finance/audit`) for every finance/M-Pesa action.

### 3. M-Pesa Daraja — sandbox (`/finance/mpesa`)
- `config/mpesa.php` + `.env` (`MPESA_*`); sandbox shortcode `174379` + public passkey prefilled; add consumer key/secret for live Daraja calls.
- **STK Push** (`mpesa/stkpush/v1/processrequest`) and **Paybill C2B** URL registration.
- Public, CSRF-exempt callbacks: `POST /mpesa/c2b/confirmation`, `/mpesa/c2b/validation`, `/mpesa/stk/callback`.
- **Automatic reconciliation** to invoice number or admission number → creates a completed M-Pesa payment + receipt and allocates FIFO.
- **Duplicate protection:** unique `trans_id` + `idempotency_key`, application lookup before posting, and a per-transaction payment guard. Replays are blocked and audited.
- **Local simulation** form posts a Daraja-shaped C2B payload through the same handler (no public tunnel needed). For real callbacks expose the app via ngrok/cloudflared and set `MPESA_CALLBACK_BASE`.

### 4. Teacher portal (`/teacher/...`)
- **One-tap offline attendance** (`/teacher/attendance`): all-present default, P/L/A/E/S statuses, live counters, `localStorage` roster cache + **offline outbox** that auto-syncs (or via Sync) to an idempotent upsert endpoint (`class+date+session`, `session+student`).
- **CBC assessments** (`/teacher/assessments`): class + learning-area pickers, **strand → sub-strand** cascading select, score grid, automatic **EE/ME/AE/BE** levels.
- **Homework** assign/list/delete (`/teacher/homework`).
- **Report cards** (`/teacher/report-cards`): one-click class generation from published assessments + attendance; printable A4 CBC card (`/teacher/report-cards/{id}`).

### 5. Parent portal (`/parent`) — English + Kiswahili
- Child switcher (only the parent’s own linked learners).
- Attendance rate + recent statuses, CBC results bars + level, **fee balance + Pay Now** (sandbox M-Pesa confirmation → receipt), and **teacher messages** inbox/compose.
- Language toggle **EN ⇄ SW** (`lang/en/portal.php`, `lang/sw/portal.php`, session locale via `/locale/{locale}`).

### 6. Student portal (`/student`)
- Weekly **timetable** (day-grouped, today highlighted), **homework** list, **private progress chart** (own subject percentages/levels), attendance and **achievement badges** computed from real attendance/results/homework.
- **No class ranking, positions or peer scores** are queried or rendered — only the learner’s own data.

### 7. Platform
- Installable **PWA** (manifest route + `public/sw.js` offline shell + generated icons), light/dark mode, school brand theming, responsive mobile bottom-nav + desktop sidebar, skeleton loaders and reduced-motion support.

---

### 8. Alerts & notifications — SMS (Africa's Talking), email, in-app (`/notifications`)
- **Four event types:** **absence** (auto when a learner is marked absent), **payment** (receipt alert after every completed payment / M-Pesa reconciliation), **results** (bulk send from class report cards), and **notices** (admin-composed to an audience).
- **Channels:** Africa's Talking SMS via `App\Services\AfricaTalkingService` (real API when `SMS_DRIVER=africastalking` + `AT_API_KEY`, otherwise a zero-network **log/sandbox driver**), email via Laravel Mail (`MAIL_MAILER=log` locally), and per-user **in-app** alerts powering the bell unread badge + personal inbox.
- **SMS cost preview:** the composer calls `POST /notifications/preview-cost` which resolves the audience and returns recipient counts, GSM/Unicode **segments**, total SMS and estimated KES cost (`SMS_COST_PER_SEGMENT`); AT returns the actual per-recipient cost after a real send and it is stored on each SMS log.
- **Audience resolution:** all parents, parents of a class, teachers, or all staff (de-duplicated by guardian/teacher/user; linked login users receive in-app copies).
- **Idempotency & audit:** absence/payment/result alerts carry an `idempotency_key` (event + record/payment/card + recipient + channel) so offline attendance replays and M-Pesa duplicate callbacks never send twice; every attempt (sent / skipped / failed) is written to `notification_logs`, and in-app rows to `in_app_notifications`. The staff centre shows stats, the composer, results sender and a filterable delivery log. Parents/students/teachers get a personal read-only alerts inbox.

---

## Database tables (40 business tables)

Migrations live in `database/migrations/`. Framework tables (`users` auth base, `cache*`, `jobs*`, `sessions`, `migrations`, …) are omitted.

| Domain | Tables |
|---|---|
| **Identity / tenancy** | `schools`, `users` *(extended: role, school_id, teacher_id, guardian_id, student_id, phone, status)* |
| **Admissions & people** | `guardians`, `students`, `student_guardian`, `transfers`, `import_batches` |
| **Academic structure** | `academic_years`, `terms`, `grade_levels`, `streams`, `classes` |
| **Curriculum & staff** | `teachers`, `subjects`, `class_subjects`, `strands`, `sub_strands` |
| **Timetable & homework** | `timetable_entries`, `homework` |
| **Attendance** | `attendance_sessions`, `attendance_records` |
| **Assessment & reports** | `assessments`, `assessment_scores`, `report_cards`, `report_card_subjects` |
| **Finance** | `finance_accounts`, `fee_structures`, `fee_items`, `invoices`, `invoice_items`, `payments`, `payment_allocations`, `credit_notes`, `bursaries` |
| **M-Pesa** | `mpesa_transactions`, `mpesa_stk_requests` |
| **Audit, messaging & alerts** | `audit_logs`, `messages`, `notification_logs`, `in_app_notifications` |

Key relationships: `schools 1—*` everything; `students *—* guardians` via `student_guardian`; `classes *— grade_level/streams/academic_year`; `fee_structures 1— fee_items`; `invoices 1— invoice_items/payments/credit_notes`; `payments *— invoices` via `payment_allocations`; `assessments 1— assessment_scores`; `report_cards 1— report_card_subjects`; `strands 1— sub_strands`.

---

## Key decisions

- **Multi-tenancy (current):** shared database, `school_id` on every tenant table, `App\Models\Concerns\BelongsToSchool` (auto-fill on create + global scope), and `App\Support\SchoolContext` which resolves the **authenticated user’s school** (fallback: first school). Route-model binding therefore returns **404 for another school’s record**. *Hardening backlog:* composite foreign keys `(school_id, id)` and a dedicated least-privilege DB user.
- **Auth & authorization:** session auth on the extended `users` table (`role` column + linked `teacher_id/guardian_id/student_id`). `App\Http\Middleware\RoleMiddleware` enforces `role:admin,bursar,…` on route groups; parent/student controllers additionally enforce **ownership** through the guardian/student relationships. No public registration — accounts are seeded.
- **Privacy:** student/parent portals are scoped to the linked learner(s); **no ranking/position** feature exists anywhere in those portals.
- **CBC levels:** `App\Services\CbcService` — EE ≥ 80 · ME 60–79 · AE 40–59 · BE 0–39 (percentage bands, tunable).
- **Money:** `DECIMAL(12,2)` KES; balances are **recomputed** from `payment_allocations` + applied `credit_notes` rather than trusted from the client.
- **Idempotency:** invoicing per learner/year/term; attendance upserts; M-Pesa unique `trans_id`/`idempotency_key`; Excel upsert by admission no./UPI.
- **Offline:** attendance outbox in `localStorage` replaying the same idempotent JSON endpoint.
- **Testing:** PHPUnit with **sqlite `:memory:` + `RefreshDatabase`** (`phpunit.xml`). `tests/Feature/PortalAccessTest.php` proves guest redirects, parent/student ownership, role boundaries and cross-school 404s (6 tests / 37 assertions); `NotificationTest` covers SMS segmentation/cost, multi-channel dispatch, absence-alert idempotency and staff-only sending (4 tests / 23 assertions). Full suite: **12 tests / 62 assertions passing**.

---

## Useful commands

```powershell
$env:Path = "C:\xampp\php;C:\xampp\mysql\bin;$env:Path"
php artisan migrate:fresh --seed      # clean DB + all demo data
php artisan test                     # full suite
php artisan db:seed --class=AuthSeeder
npm run build                        # compile assets
```

**Environment note (this machine):** PHP 8.2.12 is at `C:\xampp\php` (not on PATH; `serve.bat` sets it). The active XAMPP MariaDB 10.4.32 listens on **port 3307** (`C:\xampp\mysql\bin\my.ini`); `.env` is set accordingly. The old `C:\xampp74` MySQL service on 3306 is unrelated and left stopped. PHP extensions `gd`, `intl`, `zip` were enabled (`php.ini.bak-benedict` backup).

See **[`docs/BLUEPRINT.md`](docs/BLUEPRINT.md)** for the original full schema proposal, permission matrix and M0–M5 roadmap.
