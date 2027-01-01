# Benedicta — School Management System

A fast, **mobile-first, installable-PWA** school management system for **Kenyan CBC/CBE schools (PP1 → Senior School)**, designed for **multiple schools with strict data separation**.

Built with **Laravel 12 · PHP 8.2 · Livewire 3 · Tailwind CSS 4 · Vite 7 · MariaDB**.

> **Project status — active prototype.**
> Three modules are **real and database-backed**: (1) **Admissions → Learners → Families/Siblings → Classes/Streams → Transfers → Excel import / KEMIS export**, (2) **Finance → Fee structures → Invoices/Balances → Payments/Receipts → Bursaries → M-Pesa Daraja (sandbox) → Audit log**, and (3) **Teacher portal → offline one-tap Attendance → CBC strand/sub-strand Assessments (EE/ME/AE/BE) → Homework → printable Report cards**. The other role dashboards and the design system are high-fidelity UI on clearly-marked sample data. **Authentication/roles are not added yet, so all routes are open — do not expose this beyond localhost.**

---

## Quick start on this machine

The database, schema, demo data and built assets are already in place.

1. Start **MySQL** from the XAMPP Control Panel. This XAMPP instance runs MariaDB on **port `3307`** (see `C:\xampp\mysql\bin\my.ini`). The old `C:\xampp74` service on `3306` is a separate install — leave it alone.
2. Double-click **`serve.bat`** in the project root. It adds `C:\xampp\php` and `C:\xampp\mysql\bin` to `PATH` and starts Laravel.
3. Open **<http://127.0.0.1:8000>** (use `127.0.0.1`, not `localhost`, if `localhost` resolves to IPv6 `::1`).

Or run the commands manually in PowerShell:

```powershell
$env:Path = "C:\xampp\php;C:\xampp\mysql\bin;$env:Path"
php artisan serve --host=127.0.0.1 --port=8000
```

---

## Fresh setup

```powershell
# 1) PHP toolchain (this machine uses the XAMPP PHP; Composer lives at C:\composer)
$env:Path = "C:\xampp\php;C:\xampp\mysql\bin;$env:Path"

# 2) Install dependencies (vendor/ and node_modules/ are already present)
php C:\composer\composer.phar install
npm install

# 3) Create the database (XAMPP root has no password)
C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3307 -u root -e `
  "CREATE DATABASE IF NOT EXISTS benedict CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4) Configure environment
copy .env.example .env   # then set DB_PORT=3307, DB_DATABASE=benedict, DB_USERNAME=root, DB_PASSWORD=
php artisan key:generate

# 5) Migrate + seed (safe to re-run; seeders use updateOrCreate / duplicate checks)
php artisan migrate --seed

# 6) Build frontend assets
npm run build

# 7) Run
php artisan serve --host=127.0.0.1 --port=8000
```

> **PHP extensions:** `gd`, `intl` and `zip` were enabled in `C:\xampp\php\php.ini` (a backup is at `php.ini.bak-benedict`). Enable the same on a fresh XAMPP.

**Verified versions:** PHP 8.2.12 · Laravel Framework 12.78 · Livewire 3.8.15 · Tailwind 4.3 / Vite 7.3 · MariaDB 10.4.32 · Node 22.23 / npm 10.9 · `maatwebsite/excel` 3.1.

---

## What you can use now

### Prototype UI (sample data)
| Screen | URL |
|---|---|
| Landing / role launcher | `/` |
| Admin dashboard | `/admin` |
| Bursar / Finance dashboard | `/bursar` |
| Teacher workspace (with Livewire attendance demo) | `/teacher` |
| Parent portal (two-child switcher) | `/parent` |
| Student space (Grade 7+) | `/student` |
| Component library / design system | `/design` |

### Real, database-backed module
| Screen | URL | What it does |
|---|---|---|
| Learner register | `/students` | Search by name / admission no. / UPI, filter by class & status, responsive table + mobile cards |
| Admit learner | `/students/create` | Learner + class placement + guardian in one form |
| Learner profile | `/students/{id}` | Details, guardian, sibling chips, transfer history, KEMIS export shortcut |
| Families & siblings | `/families` | Guardian cards with all children; link any learner to a guardian; add guardian |
| Classes & streams | `/classes` | Create / edit / delete classes and streams with learner counts |
| Transfers | `/transfers` | Internal class moves, outgoing/incoming transfers, full register |
| Import / Export | `/data` | Bulk Excel/CSV import, template download, KEMIS register export, batch results |

### Seeded demo data
`1` school (**Benedicta Academy**, Nakuru) · `14` CBC grades (PP1–PP2, Grade 1–12) · streams A/B/C · `15` classes · `12` learners · `12` guardians · `14` family links · `2` transfers.

The **Mwangi family** demonstrates sibling linking: parent **David Mwangi (`0712345678`)** is linked to **Brian (Grade 7A)** and **Mercy (PP2 A)**. The Excel importer links siblings the same way — by a shared guardian phone. A fresh `php artisan migrate:fresh --seed` resets to the canonical dataset (12 learners + the finance demo described below).

---

## Excel import & KEMIS export

Open **`/data`**.

- **Template:** *Download template* gives a `.xlsx` with the accepted columns and example rows.
- **Import:** upload `.xlsx`, `.xls` or `.csv` (≤ 10 MB). Header variants are mapped automatically (`Adm No.`, `UPI`, `DOB`, `Parent Phone`, etc.).
  - Rows are validated (names, gender, date of birth); bad rows are skipped and reported per row — good rows still import.
  - **Sibling linking:** learners sharing a guardian phone are linked to the same guardian automatically.
  - Grade/stream text such as `Grade 7` + `A` or `PP2` maps to the matching class.
  - Re-importing the same **Admission no.** or **UPI** **updates** the learner; absent optional columns are preserved (partial update).
- **Export:** *Export KEMIS register* downloads a 24-column `.xlsx` aligned to the KEMIS/NEMIS learner set, including a **`KEMIS_Check_Flags`** column:
  `MISSING_UPI`, `MISSING_BIRTH_CERT`, `DUPLICATE_UPI`, `DUPLICATE_ADM_NO`, `MISSING_GUARDIAN_PHONE`, `NO_CLASS_ASSIGNED`, `INVALID_GENDER`, `DOB_TOO_YOUNG`.

---

## Finance, receipts & M-Pesa Daraja (sandbox)

A real, database-backed finance module lives under **`/finance`** (linked from the Bursar sidebar).

| Screen | URL | Purpose |
|---|---|---|
| Finance overview | `/finance` | Outstanding / collected / bursary / M-Pesa KPIs, recent receipts & invoices, highest balances, audit preview |
| Fee structures | `/finance/structures` | Per year + term + grade (or all-grades default) with multiple billable items; total auto-sums; edit/delete |
| Invoices | `/finance/invoices` | Search/filter, totals, **bulk term invoicing** from structures |
| Invoice detail | `/finance/invoices/{id}` | Line items, totals, paid/credit/balance, payment history, record payment |
| Printable receipt | `/finance/receipts/{payment}` | A4 receipt with allocation lines and print button |
| Bursaries | `/finance/bursaries` | NG-CDF / sponsor / school awards auto-distributed FIFO across open invoices as credit notes |
| M-Pesa | `/finance/mpesa` | STK Push, Paybill C2B simulation, reconciliation, transaction ledger, STK requests |
| Audit log | `/finance/audit` | Append-only actions: payments, bursaries, callbacks, reconciliation, duplicate blocks |

**How money posts:** a payment is allocated to the chosen invoice (capped at its balance) or FIFO across the learner’s open invoices. `invoices.amount_paid`, `credit_amount`, `balance` and `status` are recomputed from `payment_allocations` and applied `credit_notes`. Invoice numbers are `INV/{year}/00001`, receipts `RCT/{year}/00001`, credit notes `CRN/{year}/00001`.

**Bulk invoicing** copies each matching fee structure’s items onto a learner invoice and is idempotent per learner / year / term (already-billed learners are skipped).

### M-Pesa Daraja — start in sandbox

- Config is in `config/mpesa.php` + `.env` (`MPESA_*`). The public sandbox shortcode `174379` and sandbox passkey are prefilled; add your app’s **`MPESA_CONSUMER_KEY` / `MPESA_CONSUMER_SECRET`** from <https://developer.safaricom.co.ke> for real outbound STK Push / C2B registration.
- **STK Push:** use the form on `/finance/mpesa`. The outbound Daraja request works with valid credentials; Safaricom’s async callback still needs a **public HTTPS URL** — expose the app with ngrok/cloudflared and set `MPESA_CALLBACK_BASE=https://<your-tunnel>`, then choose **Register C2B URLs**.
- **Local callback testing (no tunnel / no credentials):** use **Simulate Paybill C2B** on `/finance/mpesa`. It builds a Daraja-shaped confirmation and runs the exact same handler. Put an **invoice number** (`INV/...`) or **admission number** (`BEN/...`) in the bill reference. Reusing the same **Trans ID** is blocked as a duplicate (no second payment).
- Real Safaricom callbacks are served at `POST /mpesa/c2b/confirmation`, `/mpesa/c2b/validation` and `/mpesa/stk/callback` (CSRF-exempt in `bootstrap/app.php`) and return the Daraja acknowledgement JSON.

**Duplicate protection:** a unique `trans_id` and `idempotency_key` at the database, an application-level lookup before posting, and a per-transaction payment guard. Every event (including blocked duplicates and unmatched references) is written to `audit_logs`.

**Seeded finance demo:** Term-1 structures (all-grades default, Grade 7 JSS, PP2), 11 invoices, one fully-matched **M-Pesa** receipt (`RKT7X2K9L01` / `RCT/2027/00001`), one partial cash receipt, and one **NG-CDF bursary** for Brian Mwangi.

---

## Teacher portal — offline attendance · CBC gradebook · homework · report cards

A real, database-backed teacher module under **`/teacher`** (Teacher sidebar). Teacher identity is a seeded default (`App\Support\TeacherContext`, Mr. Brian Kiprop) until authentication lands.

| Screen | URL | Purpose |
|---|---|---|
| One-tap attendance | `/teacher/attendance` | Class/date picker, all-present default, P/L/A/E/S status per learner, live counts, offline outbox + auto-sync |
| CBC assessments | `/teacher/assessments` | Class + learning area picker, **strand → sub-strand** cascading select, score grid, auto **EE/ME/AE/BE** levels, saved list/delete |
| Homework | `/teacher/homework` | Assign title/instructions/due date to a class + learning area; list/delete |
| Report cards | `/teacher/report-cards` | Generate class cards from published assessments + attendance; list with mean/level/attendance |
| Printable card | `/teacher/report-cards/{reportCard}` | A4 CBC report card with subject scores/levels/comments, mean, overall level, attendance, signatures and grading key |

**Tables:** `teachers`, `subjects`, `class_subjects`, `strands`, `sub_strands`, `attendance_sessions`, `attendance_records`, `assessments`, `assessment_scores`, `homework`, `report_cards`, `report_card_subjects`.

**Offline attendance:** the roster is cached in `localStorage` (and by the service-worker runtime cache). Marking is fully client-side; **Save** POSTs JSON to `teacher.attendance.save`. If the device is offline the register is queued in a `localStorage` outbox and flushed to `teacher.attendance.sync` automatically when connectivity returns (or via the **Sync** button). Server writes are idempotent — the register is upserted by `class + date + session_type` and each learner by `session + student`, so replays never double-count.

**CBC levels** (`App\Services\CbcService`) are percentage bands: **EE** 80–100 · **ME** 60–79 · **AE** 40–59 · **BE** 0–39. `ReportCardService` averages published assessment percentages per learning area, derives the overall level, summarises attendance, and upserts one card per learner per term with subject rows.

**Seeded demo:** 2 teachers, 8 Junior-Secondary learning areas, Grade 7A assignments, 7 strands / 18 sub-strands (Mathematics + Integrated Science), a week of attendance for an 8-learner Grade 7A roster, 2 strand assessments (16 scores), 2 homework items, and 8 generated report cards.

---

## Multi-tenancy (current approach)

Every tenant table carries `school_id`. Tenant models use the **`App\Models\Concerns\BelongsToSchool`** trait, which:

- auto-fills `school_id` on create from `App\Support\SchoolContext`;
- applies a global `WHERE school_id = ?` scope to queries.

The prototype runs a single seeded school. **Hardening still on the roadmap:** composite foreign keys that include `school_id` (so the database itself rejects cross-tenant references), platform super-admin + school switching, and automated cross-school isolation tests.

---

## Tech stack

| Layer | Choice |
|---|---|
| Framework | Laravel 12 (PHP ^8.2) |
| Reactivity | Livewire 3 + Alpine (bundled with Livewire) |
| Views | Blade components (`resources/views/components/ui`) |
| Styling | Tailwind CSS 4 (`@theme` tokens, class dark mode, runtime brand palettes) |
| Build | Vite 7 + `@tailwindcss/vite` |
| Database | MariaDB 10.4 / MySQL 8 |
| Excel | `maatwebsite/excel` 3.1 (PhpSpreadsheet) |
| PWA | `public/manifest.webmanifest` (route) + `public/sw.js` + icons |

The UI uses **no icon font and no chart library** — icons are inline SVG and charts are pure CSS/SVG, keeping it fast on cheap Android phones and slow connections.

---

## Project layout (key paths)

```
app/
  Http/Controllers/        Student, Family, Class, Stream, Transfer, Data, Dashboard
  Models/                  School, AcademicYear, GradeLevel, Stream, SchoolClass,
                           Guardian, Student, Transfer, ImportBatch + Concerns/BelongsToSchool
  Services/                AdmissionService, TransferService, AcademicStructureService,
                           LearnerImportService, LearnerExportService
  Imports/ Exports/        Excel row reader + array exporter
  Livewire/                AttendanceQuickTake (demo)
  Support/SchoolContext.php
config/ui.php              Brand palettes + role navigation
database/migrations/       Schools → structure → people → transfers → import_batches
database/seeders/          SchoolStructureSeeder, DemoLearnerSeeder
resources/views/
  components/layouts/      app.blade.php, portal.blade.php
  components/ui/           Reusable Blade components (button, card, stat, charts, nav…)
  dashboards/              admin, bursar, teacher, parent, student
  students/ families/ classes/ transfers/ data/
  design/showcase.blade.php
docs/BLUEPRINT.md          Full proposed schema (~60 tables), permissions matrix,
                           folder structure and M0–M5 roadmap
```

---

## Useful commands

```powershell
php artisan migrate --seed          # build + seed (idempotent)
php artisan db:seed                 # re-seed only
php artisan migrate:fresh --seed    # WARNING: drops all data
php artisan route:list              # list routes
php artisan tinker                  # explore models
npm run dev                         # Vite hot reload (otherwise use the built assets)
npm run build                       # production asset build
```

---

## Notes & gotchas

- **No authentication yet.** All routes are open for the prototype; do not expose the server beyond `localhost`.
- The five dashboards, charts and the attendance widget are **sample/interactive data**; only the Learners/Families/Classes/Transfers/Data module is persisted.
- The service worker caches static assets. If the UI looks stale after an update, **hard-refresh** or unregister the service worker in DevTools → Application → Service Workers.
- The Windows service named `mysql` points at the old `C:\xampp74` install — the active database for this project is the **`C:\xampp\mysql` instance on port 3307**.

---

## Documentation

See **[`docs/BLUEPRINT.md`](docs/BLUEPRINT.md)** for the complete proposed database schema, role/permission matrix (admin · bursar · teacher · parent · student · platform super-admin), row-level data scoping rules, full folder structure and the phased roadmap (M0–M5).
