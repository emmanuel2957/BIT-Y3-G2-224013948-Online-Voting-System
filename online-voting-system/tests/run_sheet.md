# Test Run Sheet (execution order and evidence)

Run the cases in this order because some depend on earlier ones. Reset by re-importing `schema.sql` and `seed.sql`.
Use the queries in `tests/verify.sql` to check the database. Copy each result into `tests/test_plan.md`.

| Order | Test | Account | Depends on | Evidence to capture |
|-------|------|---------|-----------|---------------------|
| 1 | TC-05a (guest blocked) | none | - | redirect to login |
| 2 | TC-03 login | admin, Frank | seed | dashboards |
| 3 | TC-04 invalid login | none | seed | error message |
| 4 | TC-01 register | none | - | phpMyAdmin hash |
| 5 | TC-02 duplicate email | none | seed | error message |
| 6 | TC-05b (voter blocked) | Frank | seed | 403 page |
| 7 | TC-07 invalid dates | admin | - | error messages |
| 8 | TC-06 create election | admin | - | details page |
| 9 | TC-08 edit election | admin | TC-06 | updated title |
| 10 | TC-10 add candidate | admin | seed | candidate list |
| 11 | TC-11 edit candidate | admin | TC-10 | updated manifesto |
| 12 | TC-12 delete candidate | admin | TC-10 | success + locked message |
| 13 | TC-09 delete election | admin | TC-08 | success + refused (has votes) |
| 14 | TC-17 AJAX search | Frank | seed | Network tab JSON |
| 15 | TC-13 vote | Frank | seed | confirmation page, votes row |
| 16 | TC-14 duplicate vote | Frank | TC-13 | error + SQL 1062 |
| 17 | TC-15 closed election | Frank | seed | refused message |
| 18 | TC-16 before start | Frank | admin creates upcoming election | refused message |
| 19 | TC-18 counting | admin | seed | results vs SQL |
| 20 | TC-19 bad CSRF | admin | - | 419 page |
| 21 | TC-20 SQL injection | any | seed | no errors, tables intact |
| 22 | TC-21 to TC-24 | any | - | screenshots |

## Forging a request (TC-15, TC-16) without tools
1. Log in as Frank. Open `/voter/election.php?id=2` and open the browser dev tools (F12) -> Elements.
2. Edit the hidden field `election_id` from `2` to `1` (closed election) and the `candidate_id` to `1`.
3. Click **Cast my vote** and confirm. Expect "This election is closed. Votes can no longer be cast."
4. For TC-16 repeat with the id of the upcoming election you created.

## Results log
| Test | Date | Tester | Actual result | Pass/Fail | Screenshot file |
|------|------|--------|---------------|-----------|-----------------|
| | | | | | |
