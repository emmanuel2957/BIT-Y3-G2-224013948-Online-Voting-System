-- Helper queries for checking test results in phpMyAdmin (SQL tab). Database: online_voting_system
USE online_voting_system;

-- TC-01 / TC-02: new voter exists once, role voter, password hashed ($2y$...)
SELECT user_id, username, email, role, LEFT(password_hash, 7) AS hash_prefix, created_at
FROM users WHERE email = 'newvoter@test.com';
SELECT email, COUNT(*) AS copies FROM users GROUP BY email HAVING copies > 1;      -- expect 0 rows

-- TC-06 / TC-08 / TC-09: election state
SELECT election_id, title, start_time, end_time, status, results_published FROM elections ORDER BY election_id DESC;

-- TC-10 / TC-11 / TC-12: candidates per election
SELECT c.candidate_id, e.title AS election, c.full_name, c.position FROM candidates c JOIN elections e USING (election_id) ORDER BY e.election_id, c.full_name;

-- TC-13 / TC-14 / TC-15 / TC-16: votes (admin-only check; never shown in the app)
SELECT v.vote_id, e.title, u.email AS voter, c.full_name AS candidate, v.voted_at
FROM votes v JOIN elections e USING (election_id) JOIN users u ON u.user_id = v.voter_id JOIN candidates c ON c.candidate_id = v.candidate_id
ORDER BY v.vote_id DESC;
SELECT election_id, voter_id, COUNT(*) AS n FROM votes GROUP BY election_id, voter_id HAVING n > 1;   -- expect 0 rows

-- TC-14: this must fail with error 1062 (replace 99 with Frank's user_id, normally 7)
-- INSERT INTO votes (election_id, candidate_id, voter_id) VALUES (2, 4, 7);

-- TC-18: manual count to compare with the Results page (election 1 -> 3 / 1 / 1)
SELECT c.full_name, COUNT(v.vote_id) AS votes
FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.candidate_id
WHERE c.election_id = 1 GROUP BY c.candidate_id, c.full_name ORDER BY votes DESC;

-- TC-20: all four tables must still exist after the injection attempts
SHOW TABLES;
