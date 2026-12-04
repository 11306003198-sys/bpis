# BPIS / SIRMS

## Week 9 Security Audit & Test Log

### Security Audit
- Short echo audit: All user and database outputs escaped with htmlspecialchars().
- query() audit: Only fixed SQL queries with no user input (students.php, test_db.php).
- SQL concatenation audit: 0 hits; all user values bound with prepare() + bindValue().

### Test Log (T1-T8)
- T1-T3 (Roles & Least Privilege): Pass - unauthorized roles receive HTTP 403 and links are hidden.
- T4 (Ownership): Pass - students can view only their own profile; other student numbers return HTTP 403.
- T5 (CSRF Tokens): Pass - missing or altered csrf_token rejected with HTTP 403.
- T6 (XSS): Pass - <script>alert(1)</script> escaped and shown as plain text.
- T7 (SQL Injection): Pass - ' OR '1'='1 treated as literal text.
- T8 (Session Time-out): Pass - idle session > 30 minutes redirects to login.php?timeout=1.
