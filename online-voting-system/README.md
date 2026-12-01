# Online Voting System

A complete web-based election platform built with **core PHP, MySQL (PDO), HTML5, CSS3 and vanilla JavaScript**.
Administrators create elections and candidates; registered voters log in, read manifestos and cast exactly one vote
per election; the system counts votes automatically and publishes results when the administrator decides.

> Academic project. No frameworks, no Composer packages, no Bootstrap/Tailwind/jQuery.

---

## 1. Features

**Administrator**
- Secure login, dashboard with SQL-aggregated statistics (voters, elections, active, completed, candidates, votes)
- Elections: create, list, view, edit, delete, activate / close / reopen / revert to draft, publish / hide results
- Candidates: add, list (filter by election), edit, delete (with manifesto)
- Registered voters list with search, voting-activity monitor (turnout + who voted when, never *whom*)
- Automatically calculated results with percentages, winner and tie handling

**Voter**
- Self-registration, secure login, dashboard
- Available elections, election details, candidate list with manifestos, **live candidate search** (Fetch API + JSON)
- Confirmation dialog, one vote per election, confirmation page, voting history (no candidate shown)
- Published results

**Rules enforced on the server and in MySQL**
- One vote per voter per election (`UNIQUE (election_id, voter_id)`)
- Candidate must belong to the election (composite foreign key)
- Votes only while `status = active` and `start_time <= now <= end_time`
- Candidates are locked once voting has begun or the election has finished
- Elections that have votes cannot be deleted

## 2. Technologies
HTML5 · CSS3 (Flexbox, Grid, media queries) · Vanilla JavaScript (DOM, validation, Fetch API) ·
PHP 7.4+ (tested on PHP 8.3) with PDO, sessions, include/require · MySQL 5.7+ / MariaDB 10.3+.

## 3. System requirements
- XAMPP (or any Apache + PHP 7.4+ + MySQL/MariaDB stack) – PHP extension `pdo_mysql` enabled (default in XAMPP)
- A modern browser (Chrome, Edge, Firefox, Safari)

## 4. Installation (XAMPP, Windows/macOS/Linux)

1. **Install and start XAMPP.** Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. **Copy the project.** Put the whole `online-voting-system` folder into XAMPP's web root:
   - Windows: `C:\xampp\htdocs\online-voting-system`
   - macOS: `/Applications/XAMPP/htdocs/online-voting-system`
   - Linux: `/opt/lampp/htdocs/online-voting-system`
3. **Create the database and tables.**
   - Open <http://localhost/phpmyadmin> → tab **Import** → choose `database/schema.sql` → **Go**.
     (This creates the database `online_voting_system` and all tables.)
   - Import `database/seed.sql` the same way to load the demo data.
   - Command-line alternative:
     ```
     mysql -u root < database/schema.sql
     mysql -u root < database/seed.sql
     ```
4. **Check the database settings** in `app/config/database.php`. XAMPP defaults are already set:

   | Setting | Value |
   |---------|-------|
   | `DB_HOST` | `127.0.0.1` |
   | `DB_PORT` | `3306` |
   | `DB_NAME` | `online_voting_system` |
   | `DB_USER` | `root` |
   | `DB_PASS` | *(empty)* |

   Change them if your MySQL uses a different user or password.
5. **Open the application:** <http://localhost/online-voting-system/public/>

The base URL is detected automatically. If links are wrong on an unusual server setup, set
`BASE_URL_OVERRIDE` in `app/config/app.php` (e.g. `'/online-voting-system/public'`).

**Quick start without Apache** (PHP 7.4+ installed): `php -S localhost:8000 -t public` from the project folder,
then open <http://localhost:8000/>. MySQL must still be running with the database imported.

**Time zone:** dates use `Africa/Johannesburg`. Change `APP_TIMEZONE` in `app/config/app.php` if needed.

## 5. Demo login credentials

| Role | Email | Password |
|------|-------|----------|
| Administrator | `admin@votesystem.test` | `Admin@12345` |
| Voter (has voted in election 1 and 2) | `alice@votesystem.test` | `Voter@12345` |
| Voter (has voted in election 1 and 2) | `bob@votesystem.test` | `Voter@12345` |
| Voter (voted in election 1 only) | `carol@votesystem.test` | `Voter@12345` |
| Voter (voted in election 1 only) | `david@votesystem.test` | `Voter@12345` |
| Voter (voted in election 1 only) | `eve@votesystem.test` | `Voter@12345` |
| Voter (has not voted – use for the live demo) | `frank@votesystem.test` | `Voter@12345` |

Sample elections: **Student Council Election 2026** (closed, results published), **Class Representative Election**
(open now), **Sports Committee Election** (draft – activate it as admin).
Dates in `seed.sql` are relative to the import time, so the demo works whenever you import it.
These are demo accounts only: change or remove them before any real use.

## 6. Pages / routes

Base: `http://localhost/online-voting-system/public`

| Area | Route | Description |
|------|-------|-------------|
| Public | `/index.php` | Home page |
| Public | `/about.php` | About the system |
| Public | `/register.php` | Voter registration |
| Public | `/login.php` | Login (admin and voter) |
| Auth | `POST /logout.php` | Logout (POST + CSRF) |
| Admin | `/admin/dashboard.php` | Dashboard statistics |
| Admin | `/admin/elections.php` | Manage elections (list) |
| Admin | `/admin/election_form.php` | Create election (`?id=` = edit) |
| Admin | `/admin/election_view.php?id=` | Election details, status actions, candidates |
| Admin | `POST /admin/election_delete.php` | Delete election |
| Admin | `POST /admin/election_status.php` | Activate / close / reopen / draft / publish / hide |
| Admin | `/admin/candidates.php` | Manage candidates (`?election_id=` filter) |
| Admin | `/admin/candidate_form.php` | Add candidate (`?election_id=`), edit (`?id=`) |
| Admin | `POST /admin/candidate_delete.php` | Delete candidate |
| Admin | `/admin/voters.php` | Registered voters |
| Admin | `/admin/activity.php` | Voting activity and turnout |
| Admin | `/admin/results.php?id=` | Automatically counted results |
| Voter | `/voter/dashboard.php` | Voter dashboard |
| Voter | `/voter/elections.php` | Available elections |
| Voter | `/voter/election.php?id=` | Details, candidates, search, voting |
| Voter | `POST /voter/vote.php` | Cast the vote |
| Voter | `/voter/confirmation.php?election_id=` | Voting confirmation |
| Voter | `/voter/history.php` | Voting history |
| Voter | `/voter/results.php?id=` | Published results |
| API | `GET /api/candidates.php?election_id=2&search=john` | JSON candidate search |

JSON response example:
```json
{"success":true,"election_id":2,"search":"jo","count":2,"data":[{"candidate_id":4,"full_name":"John Banda","position":"Class Representative","manifesto":"..."}]}
```
Errors return `{"success":false,"error":"..."}` with HTTP 400 / 401 / 404 / 405 / 500.

## 7. Project structure
```
online-voting-system/
├── app/
│   ├── init.php            loads everything, starts the session
│   ├── config/  app.php, database.php
│   ├── controllers/  Auth, Admin, Election, Candidate, Vote
│   ├── models/       User, Election, Candidate, Vote   (all SQL lives here)
│   └── helpers/      auth.php, csrf.php, validation.php, functions.php
├── public/           web root (pages, assets/css, assets/js, api/)
├── views/            layouts/, auth/, admin/, voter/, partials/, errors/
├── database/         schema.sql, seed.sql
├── docs/             architecture.md (ERD, lifecycle, ballot secrecy), demo_guide.md
├── tests/            test_plan.md
└── README.md
```
For a production server, point the web root at `public/` so `app/`, `views/` and `database/` are not web-accessible.

## 8. Security features
| Requirement | Implementation |
|-------------|----------------|
| Password storage | `password_hash()` (bcrypt) in `User::createVoter()`; `password_verify()` in `AuthController::login()` |
| SQL injection | PDO real prepared statements (`ATTR_EMULATE_PREPARES = false`) for every query; no user input concatenated into SQL |
| XSS | `e()` = `htmlspecialchars(ENT_QUOTES, UTF-8)` on all output; JS builds DOM with `textContent` |
| CSRF | Per-session token (`random_bytes`), `csrf_field()` in every POST form, `csrf_verify()` (`hash_equals`) in every POST handler → HTTP 419 |
| Sessions | HttpOnly + SameSite=Lax cookie, strict mode, `session_regenerate_id(true)` on login, idle timeout (30 min), full destroy on logout |
| Authorisation | `require_role('admin' \| 'voter')` as the first line of every protected page; unauthorised → login redirect / HTTP 403; direct URLs are protected |
| Server-side validation | All inputs re-validated in controllers/models; JS validation is only a convenience |
| Duplicate votes | `UNIQUE(election_id, voter_id)` + transaction + friendly pre-check + handling of SQLSTATE 23000 |
| Vote eligibility | Transaction with `SELECT ... FOR UPDATE` on the election; checks status, start/end time, candidate-in-election |
| Safe errors | Exceptions logged with `error_log`; users see a generic message; `display_errors` off; DB credentials never shown |
| Login hardening | Generic "invalid email or password" message, constant-work password check, 5-attempt lockout per session |
| Role escalation | Registration always creates `voter`; no way to self-register as admin |
| Logout | POST-only with CSRF token |
| Ballot secrecy | No voter→candidate view anywhere (see `docs/architecture.md` for limits and production design) |

## 9. How to test
1. Follow `tests/test_plan.md` (20 test cases: ID, steps, expected result, *Actual = Pending*, *Status = Not Run*).
2. Fill in the **Actual result** and **Pass/Fail** columns while you run each case and take screenshots.
3. Handy manual checks:
   - Open `/admin/dashboard.php` while logged out → redirected to login; as a voter → "Access denied" (403).
   - Vote twice (second tab) → second attempt is rejected.
   - Search `' OR 1=1 --` in the candidate search → no error, no extra rows.
   - PHP syntax check of all files: `find . -name "*.php" -exec php -l {} \;`

## 10. Screenshots / evidence checklist
Capture and keep for your submission:
- [ ] Home page (desktop) and home page (mobile width)
- [ ] Registration (with a validation error) and successful registration message
- [ ] Login page and failed-login message
- [ ] phpMyAdmin showing `users.password_hash` values (hashed, not plain text)
- [ ] Admin dashboard statistics
- [ ] Elections list, create form (with invalid-date error), edit form, delete confirmation
- [ ] Election details with status buttons and candidate table
- [ ] Candidate add / edit / delete
- [ ] Registered voters and voting-activity pages
- [ ] Voter dashboard, available elections, candidate list with manifestos
- [ ] Live search result (and the browser Network tab showing the JSON response)
- [ ] Vote confirmation dialog, confirmation page, duplicate-vote error
- [ ] Results page (counts, percentages, winner) and published results (voter view)
- [ ] 403 page when a voter opens an admin URL; 419 page with a bad CSRF token
- [ ] phpMyAdmin showing the `votes` table constraints (unique key and foreign keys)
- [ ] Completed `tests/test_plan.md`

## 11. Known limitations
- Simplified ballot secrecy (explained in `docs/architecture.md`).
- No email verification or password reset (not required by the brief).
- One election = one contest. For several offices, create one election per office.
- Login lockout is per browser session; production systems also need IP/account-level rate limiting and HTTPS.
