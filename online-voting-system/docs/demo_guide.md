# Demo / Recording Guide (2–3 minutes)

I have not recorded a video. Use this script to perform the demo live or to record it yourself with
Xbox Game Bar (Win+G), QuickTime (macOS) or OBS Studio. Record at 1080p, browser zoom 110 %, close other tabs.

**Before you start**
1. XAMPP: start Apache + MySQL. Import `database/schema.sql` then `database/seed.sql` (fresh demo data).
2. Use two browser profiles (or one normal + one private window): **A** = admin, **B** = voter.
3. Base URL: `http://localhost/online-voting-system/public`

| Time | Page / action | What to say |
|------|---------------|-------------|
| 0:00–0:15 | Open `/index.php`, click **About** | "This is an Online Voting System built with plain PHP, MySQL, HTML, CSS and JavaScript – no frameworks. Admins run elections, registered voters vote once per election." |
| 0:15–0:30 | **Window A:** `/login.php` → `admin@votesystem.test` / `Admin@12345`. Show the dashboard cards | "The administrator logs in. These statistics come from SQL aggregate queries." |
| 0:30–0:55 | **Admin:** Elections → **Create election**. Title `Library Committee`, start = today a few minutes ago, end = next week → Create. Show the date error first: set end before start → red message | "Dates are validated in JavaScript and again on the server." |
| 0:55–1:15 | On the election page click **+ Add candidate** twice (e.g. `Ann Lee` and `Tom Reed`, a short manifesto each). Click **Activate election** → confirm | "Candidates belong to this election. At least two are needed before it can be activated." |
| 1:15–1:30 | **Window B:** `/register.php` → register `Demo Voter`, `demo@test.com`, `Demo1234`. Then log in | "A voter registers; the password is stored hashed. Showing `users` in phpMyAdmin is optional here." |
| 1:30–1:45 | Voter: **Available elections** → open `Library Committee`. Type `ann` in the search box | "Live search uses the Fetch API to call our JSON endpoint – no page reload." (Optionally show `/api/candidates.php?election_id=…&search=ann` in a tab.) |
| 1:45–2:05 | Click **Select** under a candidate → **Cast my vote** → **Confirm vote**. Show the confirmation page | "The vote is stored inside a database transaction. The confirmation does not reveal the chosen candidate – ballot secrecy." |
| 2:05–2:20 | Go back to the election page, or open the voting page in another tab and try to vote again. Show "You have already voted" / the error message | "The database has a UNIQUE key on election and voter, so double voting is impossible even if the page is bypassed." |
| 2:20–2:45 | **Admin:** open the election → **Close election** → **Results**. Show counts, percentage bars and winner. Click **Publish results**. Switch to voter → **Published results** | "Votes are counted automatically with SQL. Results stay hidden until the election ends and the admin publishes them. Ties are detected." |
| 2:45–3:00 | Show the Activity page and shrink the browser to mobile width | "Admins can monitor turnout without seeing who voted for whom. The layout is responsive. Security: password hashing, CSRF tokens, prepared statements, output escaping and role-based access. Thank you." |

**Tips**
- If the election you create is for a quick demo, set the start time a few minutes in the past so voting is already open.
- Alternative quick path using seed data: log in as `frank@votesystem.test`, vote in *Class Representative Election*, then try again for the duplicate-vote error.
- For the results demo, use *Student Council Election 2026* (already closed with votes).
- Pause on every error message for a second so it is readable in the recording.
