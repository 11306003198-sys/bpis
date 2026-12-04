# BPIS / SIRMS

## Week 9 Security Audit
- Short echo audit: All user and database outputs escaped with htmlspecialchars().
- query() audit: Only fixed SQL queries with no user input (students.php, test_db.php).
- SQL concatenation audit: 0 hits; all user values bound with prepare() + bindValue().

## Week 9 test log    Tester: 11306003198-sys   Date: 2026-12-04

| Test | Input                          | Expected      | Actual                    | Code | Pass? |
|------|--------------------------------|---------------|---------------------------|------|-------|
| T1   | t001 -> students.php           | 403           | Blocked (staff only msg)  | 403  | Pass  |
| T2   | registrar / t001 -> add_student| open / 403    | Opens for reg / 403 t001  | 200/403 | Pass |
| T3   | registrar -> create_account    | 403           | Blocked (admin only msg)  | 403  | Pass  |
| T4   | t001 -> view_student?number=T002| 403          | Blocked (own profile msg) | 403  | Pass  |
| T5   | form without csrf_token        | 403           | Form expired error        | 403  | Pass  |
| T6   | <script> name and search       | text only     | Shown as plain text       | 200  | Pass  |
| T7   | search ' OR '1'='1             | none found    | No students found         | 200  | Pass  |
| T8   | idle past the time-out         | login+notice  | Redirected with notice    | 302  | Pass  |

## Bug log (include partner audit findings)

| Date       | What I saw                              | Cause                                       | Fix                                              | Test re-run? |
|------------|-----------------------------------------|---------------------------------------------|--------------------------------------------------|--------------|
| 2026-12-04 | Student could see staff links on home   | Lower cards in index.php lacked role check  | Wrapped cards in role check for Student vs Staff | Yes (T1)     |
| 2026-12-04 | URL ?number= allowed IDOR on corrections| Correction pages read GET/POST number       | Switched to ['student_id'] ownership    | Yes (T4)     |
