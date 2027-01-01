# Benedicta School OS — Blueprint & Handover

> Mobile-first, installable school management system for Kenyan schools (PP1 → Senior School, CBC/CBE).
> Multi-school with strict data separation. Roles: **super-admin (platform)**, **admin**, **bursar**, **teacher**, **parent**, **student (Grade 7+)**.

**Status:** UI/UX prototype + design system delivered on **Laravel 12 / PHP 8.2** with **sample data** (no database required to browse). The schema, permissions and folder structure below are the approved-for-build blueprint for the backend slice (M1+).

---

## 0. How to run the prototype

```bat
:: from C:\xampp\htdocs\benedict
serve.bat
:: or manually:
set PATH=C:\xampp\php;C:\xampp\mysql\bin;%PATH%
php artisan serve --host=127.0.0.1 --port=8000
```

Open **http://127.0.0.1:8000** (use `127.0.0.1`, not `localhost`, if IPv6 `::1` is not listening).

| URL | Screen |
|---|---|
| `/` | Landing / role launcher |
| `/admin` | School Admin dashboard |
| `/bursar` | Bursar / Finance dashboard |
| `/teacher` | Teacher workspace (with live Livewire attendance) |
| `/parent` | Parent portal (two-child switcher) |
| `/student` | Student (G7+) space |
| `/design` | Component library / design system |

- Frontend assets are already built (`npm run build`). After editing CSS/JS/Blade components, run `npm run build` (or `npm run dev`).
- Theme: the moon/sun toggle persists `benedict-theme`; preview hooks `?theme=light|dark` and `?brand=benedict|savannah|lake|acacia|crimson`.
- PWA: `/manifest.webmanifest` + `public/sw.js` + generated icons are wired. The service worker is network-first for pages and cache-first for hashed assets; it never touches `/livewire` or `/api`.

**Environment notes (this machine):** PHP 8.2.12 at `C:\xampp\php` (not on PATH); `gd`, `intl`, `zip` were enabled in `php.ini` (backup `php.ini.bak-benedict`). MariaDB 10.4.32 at `C:\xampp\mysql` is stopped — start it from XAMPP Control before migrations. The Windows service named `mysql` points at an old `C:\xampp74` install and should be set to Manual/Disabled to avoid a port conflict.

---

## 1. Stack (pinned to the approved choice)

| Layer | Choice (installed) |
|---|---|
| Language / Framework | PHP 8.2.12 · Laravel **12.78** |
| UI | Livewire **3.8** + Alpine (bundled) · Blade components |
| Styling | Tailwind CSS **4.3** via `@tailwindcss/vite` · Vite **7** |
| DB | MariaDB 10.4 / MySQL 8 (schema targets MySQL 8 syntax where useful) |
| Auth/Roles (next) | Laravel Fortify + `spatie/laravel-permission` (teams = `school_id`) |
| PDF / Excel (next) | `barryvdh/laravel-dompdf` · `maatwebsite/excel` 3.1 (PHP 8.2 compatible) |
| PWA | `vite-plugin-pwa`/Workbox or the shipped hand-written `sw.js` |
| Integrations | Hand-rolled `Http` services for Safaricom Daraja (STK Push + C2B) and SMS drivers |

> Laravel 13 / Spatie v8 / Excel v4 require PHP 8.3+; we deliberately stay on the PHP 8.2-compatible majors.

---

## 2. Multi-tenancy & strict data separation

**Model: one shared database; every tenant table carries `school_id`, enforced in depth.**

1. **Context** — `App\Support\SchoolContext` singleton + `SetSchoolContext` middleware resolve the active school from session (`current_school_id`) and verify an active `school_memberships` row. Routes may also carry `{school:code}`.
2. **ORM** — `BelongsToSchool` trait auto-fills `school_id` on create and applies a global scope. Cross-school reads require `withoutSchoolScope()` and are limited to platform admins / audited impersonation.
3. **Database** — every child table uses a **composite foreign key including `school_id`**, e.g. `attendance_records (school_id, student_id) → students (school_id, id)`, so the engine itself rejects cross-tenant references. All unique business keys include `school_id`.
4. **Authorization** — Spatie teams (`team_id = school_id`) for roles/permissions **plus** Policies for relationship scoping (teacher→assigned class, parent→linked child, student→self).
5. **Jobs/files** — queued jobs re-hydrate `SchoolContext`; files live under `storage/.../schools/{school_id}/...`.
6. **Proof** — a `tests/Feature/Tenancy` suite attempts cross-school view/update/delete for every role and asserts 404/403, plus composite-FK violation tests.

Identity is global (`users`); school profiles are tenant-scoped (`staff`, `guardians`, `students`). One user can belong to many schools and can be both staff and guardian in the same school.

---

## 3. Database schema (proposed)

**Conventions:** `id` BIGINT PK; `uuid` on people/schools; `school_id` + composite indexes/FKs on all tenant tables; timestamps + soft deletes on business records; money `DECIMAL(12,2)` KES; phones normalized `+254…`; statuses as PHP backed enums + `VARCHAR` columns.

### A. Platform / identity / audit
- **schools** — uuid, code UNIQUE, name, motto, logo, primary_color, contacts, county/sub_county/ward, registration_no, curriculum (CBC/CBE/BOTH), school_type (day/boarding/both), gender_policy, principal_*, status, timezone/locale/currency, settings JSON, trial_ends_at, soft deletes.
- **school_settings** — school_id, key, value(JSON) (cached typed settings).
- **users** — uuid, name, email NULL UNIQUE, phone NULL UNIQUE, password, avatar, status, last_login_at/school, email_verified_at, soft deletes.
- **school_memberships** — school_id, user_id, status (invited/active/suspended), invited_by, invited/joined/last_active_at, settings JSON; UNIQUE(school_id,user_id).
- **school_invitations** — school_id, email/phone, role_name, token, invited_by, expires/accepted_at.
- **otp_codes** — phone, code, purpose, consumed_at, expires_at.
- **activity_log** (+ school_id, ip, user_agent) via Spatie Activitylog; **notifications** + **notification_preferences**; framework tables (`jobs`, `cache`, `sessions`, `personal_access_tokens`).

### B. People & admissions
- **staff** — school_id, user_id NULL, staff_no UNIQUE/school, names, gender, dob, national_id, phone/email, avatar, staff_category, job_title, department, tsc_number, employment_type, dates, status, qualifications/emergency JSON.
- **guardians** — school_id, user_id NULL, names, phone/alt/email, national_id, relationship, occupation, employer, address, is_primary, channel flags, status.
- **students** — school_id, user_id NULL (G7+ logins), uuid, admission_no UNIQUE/school, upi_no (NEMIS), names, gender, dob, birth_cert_no, nationality, county, address, photo, blood_group, allergies/medical, special_needs + note, admission_date, admission_grade_id, current_class_id (denormalized), boarding_status, transport_route_id, status + reason, soft deletes.
- **student_guardian** — school_id, student_id, guardian_id, relationship, is_primary/emergency, can_pickup, can_view_academics/finance, channel flags; UNIQUE(student,guardian).
- **student_documents** — type, title, file_path, uploaded_by, verified_at.
- **student_status_history** — admission/transfer/exit, from/to class, date, reason, ref, processed_by.

### C. Academic / CBC-CBE
- **academic_years** (school_id, name, start/end, is_current, status) · **terms** (year_id, name, sequence 1–3, dates, midterm, is_current).
- **grade_levels** global catalog — code PP1/PP2/G1…G12, name, stage (pre-primary/lower/upper primary/junior/senior), sequence, curriculum, age range.
- **school_grades** — school_id, grade_level_id, custom_name, is_offered, admission_prefix.
- **streams** (school_id, name/code) · **classes** — year_id, grade_level_id, stream_id, name (Grade 7A), class_teacher_id, room, capacity; UNIQUE(year,name).
- **student_enrollments** — student_id, year_id, class_id, grade_level_id, roll_no, boarding, pathway_id, combination_id, status (active/repeated/promoted/transferred/completed), previous_class_id; UNIQUE(student,year).
- **pathways** (STEM/Social Sciences/Arts & Sports) · **subject_combinations** + pivot · **subjects** (school-scoped copy of catalog: code, name, short, is_learning_area, category, pathway, color).
- **class_subjects** — class_id, subject_id, teacher_id, is_compulsory, lessons_per_week; UNIQUE(class,subject).
- **periods** (bell schedule) · **timetable_entries** — year/term, class, subject, teacher, period, day_of_week, room.
- **strands → sub_strands → competencies** (CBC curriculum tree, Phase 4).

### D. Attendance
- **attendance_sessions** — year/term, class, date, session_type (morning/afternoon/full), taken_by, taken_at, is_locked; UNIQUE(class,date,type).
- **attendance_records** — session_id, student_id, class_id, status (present/absent/late/excused/sick), arrival_time, note, recorded_by; UNIQUE(session,student).
- **staff_attendance** (staff_id, date, status, check_in/out, method).

### E. Assessment, CBC grading & reporting
- **grading_scales** + **grading_scale_items** (EE/ME/AE/BE or A–E bands, min/max, points, descriptor, color).
- **assessment_types** (opener/mid/end/weekly/project; formative/summative; weight).
- **assessments** — year/term, class, subject, type, title, date, max_score, weight, is_published.
- **assessment_scores** — assessment_id, student_id, subject_id, class_id, score, grade_label, cbc_level, remark, recorded_by; UNIQUE(assessment,student,subject).
- **competency_ratings** — student, subject, strand/sub_strand, assessment, level, observation, assessed_by.
- **report_cards** — student, year, term, class, mean, grade, total, position, attendance summary, teacher/head remarks, status (draft/submitted/approved/published), approvals, pdf_path; UNIQUE(student,year,term).
- **report_card_subjects** + **report_card_competencies** (immutable snapshots).
- **promotions** — year, student, from/to class, decision (promote/repeat/transfer/graduate/withdraw), notes, decided_by.

### F. Finance (bursar)
- **finance_accounts** — chart of accounts (code, name, type asset/liability/income/expense/equity, parent, is_system).
- **fee_structures** (year, term NULL=annual, name, code, total, applies_to) + **fee_structure_grades** + **fee_items** (structure, account, name, code, amount, frequency per_term/annual/one_time, optional).
- **invoices** — invoice_no UNIQUE/school, student, year/term, class snapshot, dates, subtotal/discount/tax/total/paid/balance, status (draft/issued/partial/paid/overdue/void), void metadata.
- **invoice_items** — invoice, fee_item, account, description, qty, unit/discount/tax, line_total.
- **payments** — receipt_no UNIQUE/school, student, invoice NULL, year/term, amount, date, method (cash/mpesa/bank/cheque/card), reference, mpesa_transaction_id, bank_account_id, cheque_no, payer, received_by, account, status (pending/completed/reversed/bounced).
- **payment_allocations** — payment_id, invoice_id, amount (many-to-many; over/under-payment safe).
- **credit_notes** (discount/waiver/refund/credit/charge; approval workflow) · **bursaries** (provider e.g. NG-CDF, ref, amount, award date) · **expenses** + approval/payment status · **vendors** · **bank_accounts**.
- **mpesa_transactions** (C2B/STK ledger: trans_id UNIQUE, time, amount, msisdn, bill_ref, names, raw JSON, status matched/unmatched, invoice/payment) · **mpesa_stk_requests** (checkout/merchant IDs, phone, amount, result, receipt).
- **sms_messages / sms_batches / sms_templates** (provider, provider id, status, cost, purpose).

### G. Communication & engagement
- **announcements** (audience all/roles/classes/custom JSON, channels in_app/sms/email/push, pin, publish/expiry) + **announcement_reads**.
- **conversations / conversation_participants / messages** (teacher↔parent/student).
- **push_subscriptions** (endpoint unique, keys) · **school_events** (calendar + audience).

### H. Welfare & operations (later phases)
- **discipline_cases + updates/actions** · **health_visits** · **dormitories/rooms/bed_assignments** · **transport_routes/stops/student_transport** · **library_books/loans** · **inventory_items/stock_movements** · **assignments/submissions/resources**.

### I. Platform / SaaS (only if billing is chosen)
- **plans** (price, limits JSON, features) · **subscriptions** (school, plan, status, trial/period, provider ref) · **platform_invoices** · **school_usage_counters** · **platform_settings**.

---

## 4. Roles & permissions

Mechanism: Spatie Permission **teams** (`team_id = school_id`). Permission catalog is `module.action`; the five school roles are seeded per school; `super_admin` is global (`Gate::before`) and enters tenant data only via audited impersonation.

Permission groups: `schools.*`, `settings.manage`, `users.*`, `roles.*`, `staff.*`, `students.*` (view/create/update/delete/admit/transfer/export/reset-login), `guardians.*`, `academics.years|terms|grades|classes|subjects|timetable.*`, `attendance.view|take|lock|export`, `assessments.create|enter-scores|publish`, `reports.generate|view|publish|export`, `finance.fees|invoices|payments|adjustments.approve|expenses|mpesa|reports.*`, `communication.announcements|sms|messages.*`, `welfare.*`, `audit.view`, `exports.*`, `platform.schools|plans|impersonate`.

**Access matrix (within a school):**

| Module | Admin | Bursar | Teacher | Parent | Student G7+ |
|---|---|---|---|---|---|
| School settings / users / roles | Full | View contacts | – | – | – |
| Students & admissions | Full | View + contacts | Scoped (assigned classes) | Own children | Self |
| Academic setup / timetable | Full | View | View / own schedule | Child’s | Own |
| Attendance | Full + lock | View | Take (assigned) | Child’s | Own |
| Assessments / gradebook | Full + publish | – | Enter (assigned) | Published child | Published own |
| Report cards | Approve/publish | – | Draft (class teacher) | Child’s | Own |
| Fee structures / invoices / payments | Full | Full | – | View & pay (child) | – |
| Refunds / adjustments / expenses | Approve | Create/manage | – | – | – |
| M-Pesa / bank reconciliation | Oversight | Full | – | Pay | – |
| Announcements / messages | Full | Fee audience | Class-level | ↔ teachers | ↔ teachers |
| Reports / exports / audit | Full + audit | Finance reports | Class reports | – | – |

**Row-level scopes:** Admin = all school rows; Bursar = all finance + read-only people contacts; Teacher = only `class_subjects.teacher_id` / `classes.class_teacher_id`; Parent = only `student_guardian` links (with per-link academic/finance/SMS flags); Student = `students.user_id = self`, login only for Grade ≥ 7, finance hidden. Dual-role users get both scopes + an in-app role switcher.

---

## 5. Folder structure

```
benedict/
├─ app/
│  ├─ Actions/                 # AdmitStudent, RecordPayment, BulkBill, TakeAttendance, PromoteClass, GenerateReportCards
│  ├─ Enums/                   # UserRole, AttendanceStatus, InvoiceStatus, PaymentMethod, CbcLevel, StudentStatus…
│  ├─ Livewire/                # AttendanceQuickTake (delivered); Admin/Bursar/Teacher/Parent/Student components
│  ├─ Models/{Concerns,Platform,Identity,People,Academic,Attendance,Assessment,Report,Finance,Communication}/
│  ├─ Http/{Controllers/{Platform,School/{Admin,Bursar,Teacher,Parent,Student},Auth,Api}, Middleware, Requests, Resources}
│  ├─ Policies/  Services/{SchoolContext,Finance,Academic,Communication,Reports}
│  ├─ Jobs/  Notifications/  View/Components/
├─ bootstrap/app.php           # middleware aliases, route groups (L12 style)
├─ config/ui.php               # brands + role navigation (delivered)
├─ database/{migrations,seeders,factories}
├─ resources/
│  ├─ css/app.css              # Tailwind 4 tokens, brand presets, motion, skeletons, fields (delivered)
│  ├─ js/app.js                # theme/school runtime, toasts, counters, SW register (delivered)
│  └─ views/
│     ├─ components/
│     │  ├─ icon.blade.php
│     │  ├─ layouts/{app,portal}.blade.php        (delivered)
│     │  └─ ui/ (button, card, badge, avatar, stat, progress, skeleton, dropdown, menu-item,
│     │          nav-item, bottom-item, section-title, empty-state, school-switcher,
│     │          chart/{bars,donut,sparkline})   (delivered)
│     ├─ dashboards/{admin,bursar,teacher,parent,student}.blade.php  (delivered, sample data)
│     ├─ design/showcase.blade.php                (delivered)
│     ├─ livewire/attendance-quick-take.blade.php (delivered)
│     └─ welcome.blade.php                       (delivered)
├─ public/{sw.js,manifest via route,icons/,favicon.svg}
├─ routes/{web.php (delivered), platform.php, school.php, api.php, console.php}
├─ tests/Feature/{Tenancy,Roles,Admissions,Attendance,Finance,Reports,Portals}
└─ docs/BLUEPRINT.md
```

---

## 6. UI/UX system (delivered)

- **Mobile-first** with 44px+ targets, bottom tabs + slide-up "all modules" sheet on phones; dense sidebar + top bar on desktop.
- **Light/dark** via `.dark` class + pre-paint script (no flash); semantic CSS variables (`canvas/surface/surface2/line/ink/muted`).
- **School branding** via `data-brand` + full color scales (Benedict teal, Savannah amber, Lake blue, Acacia violet, Crimson rose), switchable live and persisted.
- **Motion:** staggered rise/pop entrances, press scale, bar/column grow, shimmer skeletons, toasts, floating hero cards — all transform/opacity based and disabled under `prefers-reduced-motion`.
- **Performance:** system font stack, inline SVG icon set, pure CSS/SVG charts (no chart/icon library), ~13 KB gzip CSS + ~26 KB gzip app JS, lazy `content-visibility` on long lists.
- **Patterns:** skeleton loaders, empty states, status badges, animated counters, progress bars, donut/bars/sparkline charts, dropdowns, school switcher, global toast, top route bar.

**QA performed (headless Chrome + Puppeteer):** all 9 routes HTTP 200; `document.scrollWidth === 390` on every mobile dashboard (no horizontal overflow); zero page/console errors; Livewire flow *choose Late → Submit → “Attendance saved”* verified; light + dark + 5 brands render; screenshots visually inspected at 390px and 1440px.

---

## 7. Roadmap

- **M0 (done):** environment, Laravel 12 + Livewire 3 + Tailwind 4, design system, 5 sample dashboards, landing, showcase, PWA shell, QA.
- **M1 — Foundation (needs approval):** start MariaDB; create `benedict` DB + least-privilege user; migrations for schools/users/memberships + tenancy trait/context/middleware + composite FKs; Fortify auth; Spatie roles/permissions seeder; school onboarding + academic setup; admissions (students/guardians/staff); wire Admin dashboard to real data.
- **M2 — Daily operations:** attendance sessions/records + lock, timetable + class assignments, announcements/notifications, parent/student read portals.
- **M3 — Finance:** accounts, fee structures, bulk invoicing, payments/allocations/receipts, adjustments/bursaries/expenses, arrears, M-Pesa STK/C2B + reconciliation, SMS reminders.
- **M4 — CBC reporting:** assessment types, gradebook, strands/competencies/rubrics, report cards + PDF, positions, promotion.
- **M5 — Engagement/ops:** messaging, push, calendar, discipline, health, boarding, transport, library/inventory, e-learning, offline attendance queue; optional SaaS billing.

### Decisions to confirm before M1
1. **Tenancy:** shared DB + `school_id` + composite FKs (recommended) vs DB-per-school vs hybrid.
2. **Product shape:** multiple schools, no billing yet (recommended) vs SaaS plans/billing now vs single school (keep `school_id` anyway).
3. **Integrations timing:** manual payments first, M-Pesa/SMS in M3 (recommended) vs wire Daraja + SMS provider early (credentials needed).
4. **Runtime:** stay PHP 8.2 / Laravel 12 (current) — confirmed.
