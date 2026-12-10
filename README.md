# BPIS / SIRMS — Student Information and Registration Management System

Classroom project for Full Stack Web Development (DIT, RIM, 2026).  
**Synthetic data only.** No real names, numbers, photos or passwords.

## 1. What it does
SIRMS (Student Information and Registration Management System) allows students and registration staff to manage academic profiles and correction requests securely. Students can view their own profiles and submit profile revision requests, while Registration staff and Admins can search records live, add new students with verified permanent addresses, review correction requests, and view summary reports.

## 2. Features (release v1.0)
- Student list with search, filter, sort and pages
- Corrections as pending revisions (Draft -> Submitted)
- Login, logout, roles (Student, Registration, Admin), ownership checks
- CSRF tokens, escaping, prepared statements, idle time-out
- JSON API (`api/`) and a Fetch live search (`live_search.php`) + report (`report.php`)
- Permanent address: Dzongkhag -> Gewog -> Village dropdowns (Fetch)

## 3. Install on the LAN server
1. Copy the folder into your web root (`htdocs/bpis`).
2. Copy `includes/config.sample.php` to `includes/config.php` (your DB details).
3. Import (in `database/`) `sirms_schema.sql`, `sirms_seed.sql`, then `week11_address.sql`.
4. Open `setup_accounts.php` once, then delete it.
5. (Photo homework only) make `uploads/photos/` writable.

## 4. Demo Accounts
- **Admin:** `admin`
- **Registration Staff:** `registrar`
- **Student:** `t001`

## 5. API Endpoints (Week 10–11)

| Method | Endpoint | Access | Purpose |
|--------|----------|--------|---------|
| GET | `api/status.php` | Public / Logged-in | Health check and session status |
| GET | `api/me.php` | Logged-in | Current user info and CSRF token |
| GET | `api/students.php` | Staff only (`Registration`, `Admin`) | Search and paginate students |
| GET | `api/student.php` | Staff or Owner | Single student record |
| GET | `api/report.php` | Staff only (`Registration`, `Admin`) | Total students, counts by programme & revision status |
| GET | `api/gewogs.php` | Logged-in | List gewogs for a given `dzongkhag_id` |
| GET | `api/villages.php` | Logged-in | List villages for a given `gewog_id` |

## 6. Security Audit (Week 9 & Week 11)
- **Short echo & XSS audit:** All user and database outputs in PHP escaped with `htmlspecialchars()`; JavaScript DOM updates use `.textContent` (never `.innerHTML` for data).
- **`query()` audit:** Only fixed SQL queries with no user input (`students.php`, `test_db.php`, `api/report.php`).
- **SQL concatenation audit:** 0 hits; all user values bound with `prepare()` + `bindValue()`.
- **Access & CSRF:** Role guards (`require_staff.php`, `require_admin.php`), ownership checks via session `student_id`, and CSRF tokens on all POST forms.

## 7. Test Logs

### Week 9 Test Log — Tester: 11306003198-sys | Date: 2026-12-04

| Test | Input                          | Expected      | Actual                    | Code | Pass? |
|------|--------------------------------|---------------|---------------------------|------|-------|
| T1   | t001 -> students.php           | 403           | Blocked (staff only msg)  | 403  | Pass  |
| T2   | registrar / t001 -> add_student| open / 403    | Opens for reg / 403 t001  | 200/403 | Pass |
| T3   | registrar -> create_account    | 403           | Blocked (admin only msg)  | 403  | Pass  |
| T4   | t001 -> view_student?number=T002| 403          | Blocked (own profile msg) | 403  | Pass  |
| T5   | form without csrf_token        | 403           | Form expired error        | 403  | Pass  |
| T6   | `<script>` name and search     | text only     | Shown as plain text       | 200  | Pass  |
| T7   | search `' OR '1'='1`           | none found    | No students found         | 200  | Pass  |
| T8   | idle past the time-out         | login+notice  | Redirected with notice    | 302  | Pass  |

### Week 11 Test Log — Tester: 11306003198-sys | Date: 2026-12-09

| Test | Input                                | Expected result                 | Actual | Type     | Pass? |
|------|--------------------------------------|---------------------------------|--------|----------|-------|
| T1   | Live search: type "ma"               | 3 rows, no page reload          |        | Positive |       |
| T2   | Live search with the server stopped  | "Could not reach SIRMS..."      |        | Negative |       |
| T3   | Search a `<script>` name             | Shown as text, no pop-up        |        | Security |       |
| T4   | Report vs phpMyAdmin GROUP BY        | Same numbers                    |        | Positive |       |
| T5   | t001: api/report.php and report.php  | 403                             |        | Security |       |
| T6   | Add a student: B -> B1 -> B1-2       | Profile shows the address       |        | Positive |       |
| T7   | Fake address (DevTools option value) | "That address does not exist"   |        | Security |       |
| T8   | `git ls-files` and `git tag`         | No secrets/photos; `v1.0-rc`    |        | Release  |       |

## 8. Bug Log (including partner audit findings)

| Date       | What I saw                              | Cause                                       | Fix                                              | Test re-run? |
|------------|-----------------------------------------|---------------------------------------------|--------------------------------------------------|--------------|
| 2026-12-04 | Student could see staff links on home   | Lower cards in index.php lacked role check  | Wrapped cards in role check for Student vs Staff | Yes (T1)     |
| 2026-12-04 | URL ?number= allowed IDOR on corrections| Correction pages read GET/POST number       | Switched to `$_SESSION['student_id']` ownership  | Yes (T4)     |
| 2026-12-09 | Table `mongar_nirmal.users` didn't exist| `users` table was inside `sims` database    | Copied `users` table into `mongar_nirmal`        | Yes          |

## 9. Known Issues & Exit Ticket (Week 11)
- **What worked today:** Live search with `fetch()`, `GROUP BY` bar charts on the report page, and dependent Dzongkhag -> Gewog -> Village dropdowns.
- **What broke — and how I fixed it:** The login page threw a missing `users` table error in `mongar_nirmal`; fixed by copying the `users` table structure and data from `sims` in phpMyAdmin.
- **Which bug from the peer test will I fix first, and why:** *(Fill in after swapping with your partner)*
