# Test Plan – Online Voting System

**Base URL:** `http://localhost/online-voting-system/public`
**Test data:** import `database/schema.sql` then `database/seed.sql` before starting (re-import to reset).

| Account | Email | Password |
|---------|-------|----------|
| Admin | admin@votesystem.test | Admin@12345 |
| Voter (not voted) | frank@votesystem.test | Voter@12345 |
| Voter (already voted in election 2) | alice@votesystem.test | Voter@12345 |

Seed elections: **1** Student Council (closed, published) · **2** Class Representative (open) · **3** Sports Committee (draft).

Instructions: run each case, write what really happened in **Actual result**, then set **Status** to Pass or Fail.
"Actual result" starts as *Pending* and "Status" as *Not Run*.

---

### TC-01 Successful voter registration
- **Preconditions:** Logged out; email `newvoter@test.com` not registered.
- **Steps:** 1) Open `/register.php`. 2) Name `New Voter`, email `newvoter@test.com`, password `Secret123`, confirm `Secret123`. 3) Submit.
- **Expected:** Redirect to `/login.php` with the message "Account created successfully". In phpMyAdmin the new row has role `voter` and a hashed `password_hash` (starts with `$2y$`).
- **Actual result:** Pending  **Status:** Not Run

### TC-02 Duplicate email registration
- **Preconditions:** `alice@votesystem.test` exists.
- **Steps:** 1) Open `/register.php`. 2) Fill valid data using email `alice@votesystem.test`. 3) Submit.
- **Expected:** Form re-displayed with "This email address is already registered." No new row created.
- **Actual result:** Pending  **Status:** Not Run

### TC-03 Successful login (admin and voter)
- **Preconditions:** Logged out.
- **Steps:** 1) Open `/login.php`. 2) Log in as admin. 3) Log out. 4) Log in as `frank@votesystem.test`.
- **Expected:** Admin lands on `/admin/dashboard.php`; voter lands on `/voter/dashboard.php`. Welcome message shown. Session cookie changes after login (session id regenerated).
- **Actual result:** Pending  **Status:** Not Run

### TC-04 Invalid login credentials
- **Preconditions:** Logged out.
- **Steps:** 1) Open `/login.php`. 2) Enter `admin@votesystem.test` with password `WrongPass1`. 3) Submit. 4) Repeat with an unknown email.
- **Expected:** Both attempts show the same generic message "Invalid email or password." and stay on the login page. After 5 failures: "Too many failed attempts…".
- **Actual result:** Pending  **Status:** Not Run

### TC-05 Unauthorized access to the admin dashboard
- **Preconditions:** (a) logged out, then (b) logged in as voter Frank.
- **Steps:** 1) (a) Open `/admin/dashboard.php`. 2) (b) Log in as Frank and open `/admin/dashboard.php`, `/admin/elections.php`, `/admin/results.php`.
- **Expected:** (a) Redirect to login with "Please log in to continue." (b) HTTP 403 "Access denied" page for every admin URL.
- **Actual result:** Pending  **Status:** Not Run

### TC-06 Successful election creation
- **Preconditions:** Logged in as admin.
- **Steps:** 1) `/admin/elections.php` → **Create election**. 2) Title `Library Committee`, start = tomorrow 09:00, end = 7 days later 17:00. 3) Submit.
- **Expected:** Redirect to the election details page, message "Election created as a draft", state **Draft**, 0 candidates.
- **Actual result:** Pending  **Status:** Not Run

### TC-07 Invalid election dates
- **Preconditions:** Logged in as admin.
- **Steps:** 1) Open `/admin/election_form.php`. 2) Set end time **before** start time. Submit. 3) Set both dates in the past. Submit. 4) Leave the dates empty and disable JavaScript (or edit the request) and submit.
- **Expected:** "The end time must be after the start time." / "The end time must be in the future." / "Please enter a valid … date and time." Nothing is saved. The server rejects the data even when JavaScript is bypassed.
- **Actual result:** Pending  **Status:** Not Run

### TC-08 Successful election editing
- **Preconditions:** Election "Library Committee" (TC-06) exists.
- **Steps:** 1) Open it → **Edit**. 2) Change title to `Library Committee 2026` and add a description. 3) Save.
- **Expected:** Message "Election updated successfully"; new title and description visible on the details page and in the list.
- **Actual result:** Pending  **Status:** Not Run

### TC-09 Election deletion
- **Preconditions:** (a) "Library Committee 2026" has no votes; (b) election 2 has votes.
- **Steps:** 1) Delete "Library Committee 2026", confirm the dialog. 2) Look for a Delete button on election 2; then send a manual POST to `election_delete.php` for election 2 (or use browser dev tools).
- **Expected:** (a) Election removed with a success message; its candidates are removed too. (b) No Delete button for election 2; a forced request is refused with "already has votes and cannot be deleted". Cancelling the confirm dialog deletes nothing.
- **Actual result:** Pending  **Status:** Not Run

### TC-10 Successful candidate creation
- **Preconditions:** Logged in as admin; election 3 (draft) exists.
- **Steps:** 1) `/admin/candidates.php` → **Add candidate**. 2) Election `Sports Committee Election`, name `Zanele Ndlovu`, position `Sports Committee Chairperson`, manifesto text. 3) Submit.
- **Expected:** "Candidate added successfully"; the candidate appears in the list for that election.
- **Actual result:** Pending  **Status:** Not Run

### TC-11 Candidate editing
- **Preconditions:** Candidate from TC-10 exists.
- **Steps:** 1) Click **Edit** next to the candidate. 2) Change the manifesto. 3) Save.
- **Expected:** "Candidate updated successfully"; the election field is read-only; new manifesto visible.
- **Actual result:** Pending  **Status:** Not Run

### TC-12 Candidate deletion
- **Preconditions:** Candidate from TC-10 exists; election 3 has no votes.
- **Steps:** 1) Click **Delete**, confirm. 2) Try to delete a candidate of election 2 (which already has votes).
- **Expected:** First deletion succeeds. Second is refused: "Voting has already started for this election, so its candidates are locked."
- **Actual result:** Pending  **Status:** Not Run

### TC-13 Successful vote submission
- **Preconditions:** Logged in as `frank@votesystem.test`; election 2 is open; Frank has not voted.
- **Steps:** 1) `/voter/elections.php` → election 2 → **View candidates & vote**. 2) Click **Select** under a candidate. 3) Press **Cast my vote**, then **Confirm vote** in the dialog.
- **Expected:** Redirect to the confirmation page with a reference number and time (no candidate name). One new row in `votes`. Election card now shows "You have voted"; vote listed in Voting history.
- **Actual result:** Pending  **Status:** Not Run

### TC-14 Duplicate voting attempt
- **Preconditions:** Frank has voted in election 2 (TC-13).
- **Steps:** 1) Open `/voter/election.php?id=2` again. 2) Open an old copy of the voting page in another tab (or re-submit the POST) and submit. 3) In phpMyAdmin try `INSERT INTO votes (election_id,candidate_id,voter_id) VALUES (2,4,<Frank's id>)`.
- **Expected:** The page shows "You have already voted" and has no voting form. A re-submitted request is rejected with "You have already voted in this election." The SQL insert fails with error 1062 (duplicate entry for `uq_votes_election_voter`). Vote count unchanged.
- **Actual result:** Pending  **Status:** Not Run

### TC-15 Voting in a closed election
- **Preconditions:** Election 1 is closed. Logged in as Frank (who has no votes).
- **Steps:** 1) Open `/voter/election.php?id=1` – no voting form is shown. 2) Send a forged POST to `/voter/vote.php` with `election_id=1`, `candidate_id=1` and a valid CSRF token (copy it from the page source of any form).
- **Expected:** "Voting is over" notice on the page. Forged request is refused: "This election is closed. Votes can no longer be cast." No row inserted.
- **Actual result:** Pending  **Status:** Not Run

### TC-16 Voting before the election starts
- **Preconditions:** Admin creates an election starting tomorrow with 2 candidates and activates it (state **Upcoming**).
- **Steps:** 1) As a voter open the election page. 2) Forge a POST to `/voter/vote.php` for it.
- **Expected:** Page says "Voting opens on …" with no vote form. Forged request is refused: "Voting for this election has not started yet." No vote stored.
- **Actual result:** Pending  **Status:** Not Run

### TC-17 Candidate search through AJAX (Fetch API)
- **Preconditions:** Logged in as a voter; `/voter/election.php?id=2` open; browser dev tools → Network tab.
- **Steps:** 1) Type `jo` in the search box. 2) Type `zzz`. 3) Clear the box. 4) Open `/api/candidates.php?election_id=2&search=jo` directly. 5) Log out and open the API URL again. 6) Open `/api/candidates.php?election_id=abc`.
- **Expected:** The list updates without a page reload (John Banda, Johanna Pillay for `jo`); "No candidates match your search." for `zzz`; all candidates when cleared. The API returns `Content-Type: application/json` with `success:true`. Logged out → HTTP 401 JSON. Invalid id → HTTP 400 JSON.
- **Actual result:** Pending  **Status:** Not Run

### TC-18 Automatic vote counting
- **Preconditions:** Logged in as admin; election 1 has 5 seeded votes (Thandi 3, Peter 1, Lerato 1).
- **Steps:** 1) `/admin/results.php?id=1`. 2) Compare with `SELECT candidate_id, COUNT(*) FROM votes WHERE election_id=1 GROUP BY candidate_id;`. 3) Open results for election 2 (still open). 4) For a tie: close election 2 after Alice→Johanna and Bob→John (1 vote each).
- **Expected:** Election 1: Thandi 60 %, Peter 20 %, Lerato 20 %, winner Thandi Mokoena, total 5. Numbers match the SQL. Election 2 while open: "Results … not available yet". After closing with 1–1: banner "It's a tie!".
- **Actual result:** Pending  **Status:** Not Run

### TC-19 Invalid CSRF token
- **Preconditions:** Logged in as admin.
- **Steps:** 1) Open any form (e.g. Create election). 2) In dev tools edit the hidden `csrf_token` value (or delete the field). 3) Submit. 4) Repeat on the login form and on the vote form.
- **Expected:** HTTP 419 "Security check failed" page. Nothing is created, changed or voted.
- **Actual result:** Pending  **Status:** Not Run

### TC-20 SQL injection attempt
- **Preconditions:** Logged in (voter or admin).
- **Steps:** 1) Login form: email `admin@votesystem.test' OR '1'='1`, password `x`. 2) Candidate search box: `' OR 1=1 --` and `%`. 3) URL: `/voter/election.php?id=2 OR 1=1`, `/admin/election_view.php?id=1;DROP TABLE votes`. 4) Voters search: `' UNION SELECT 1,2,3,4,5 --`.
- **Expected:** Login fails with the generic message; searches return no extra data (the `%` search matches only literal "%" text); invalid ids give a 404 page; no SQL errors appear and all tables are intact.
- **Actual result:** Pending  **Status:** Not Run

### TC-21 (extra) XSS output escaping
- **Steps:** As admin add a candidate named `<script>alert(1)</script>`; view it on the voter page, in the live search and in the results.
- **Expected:** The text is shown literally; no script runs.
- **Actual result:** Pending  **Status:** Not Run

### TC-22 (extra) Ballot secrecy
- **Steps:** Review voter history, confirmation page, admin voters list, activity page and results.
- **Expected:** No page shows which candidate a specific voter chose.
- **Actual result:** Pending  **Status:** Not Run

### TC-23 (extra) Responsive layout
- **Steps:** Use browser dev tools device mode at 1280 px, 768 px and 375 px on home, login, voting and admin tables.
- **Expected:** No horizontal page scroll; menu collapses into a hamburger on mobile; tables turn into stacked cards on phones.
- **Actual result:** Pending  **Status:** Not Run

### TC-24 (extra) Session logout and protected back button
- **Steps:** Log in, click **Log out**, press the browser Back button, then reload.
- **Expected:** Protected pages redirect to login; the session cookie is replaced.
- **Actual result:** Pending  **Status:** Not Run

---

## Summary table

| ID | Area | Status |
|----|------|--------|
| TC-01 – TC-24 | see above | Not Run |

## Automated checks already run by the developer (logic layer)
A throw-away script exercised the models against an in-memory SQLite copy of the schema (MySQL was not available in
the build environment): duplicate-vote rejection, closed/upcoming/expired/draft rejection, cross-election candidate
rejection, unique and composite-FK constraints, counting, percentages, tie detection, state calculation and dashboard
aggregates (37 checks passed). Page-level checks over HTTP: login/register render, 302 redirects for guests,
419 on missing CSRF token, JSON API 401/405 responses. **A full end-to-end run on MySQL (the test cases above) still has to be performed by you.**
