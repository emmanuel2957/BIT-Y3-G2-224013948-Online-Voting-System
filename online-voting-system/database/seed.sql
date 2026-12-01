-- =====================================================================
-- Online Voting System - Sample Data
-- File: database/seed.sql   (import AFTER schema.sql)
--
-- DEMO LOGINS
--   Administrator : admin@votesystem.test    / Admin@12345
--   Voters        : alice@votesystem.test    / Voter@12345
--                   bob@votesystem.test      / Voter@12345
--                   carol@votesystem.test    / Voter@12345
--                   david@votesystem.test    / Voter@12345
--                   eve@votesystem.test      / Voter@12345
--                   frank@votesystem.test    / Voter@12345   (has not voted yet)
--
-- Passwords are stored as bcrypt hashes created with PHP password_hash().
-- Election dates are relative to NOW() so the demo always works.
-- =====================================================================

USE online_voting_system;

-- ---------------- users ----------------
INSERT INTO users (user_id, username, email, password_hash, role) VALUES
(1, 'System Admin', 'admin@votesystem.test', '$2y$10$j81yp62zsghulzFFY9b3TO0GsjsV0picGQqTSz4EzwXjNMS2FM62C', 'admin'),
(2, 'Alice Moyo',   'alice@votesystem.test', '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter'),
(3, 'Bob Nkosi',    'bob@votesystem.test',   '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter'),
(4, 'Carol Dube',   'carol@votesystem.test', '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter'),
(5, 'David Smith',  'david@votesystem.test', '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter'),
(6, 'Eve Khumalo',  'eve@votesystem.test',   '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter'),
(7, 'Frank Naidoo', 'frank@votesystem.test', '$2y$10$JijIo.3WDutGQ5pnxpuifeqAvsEKDphjjtkDgLCQ/JCs4wRxT/NFm', 'voter');

-- ---------------- elections ----------------
-- 1: finished and published (shows results)
-- 2: currently open for voting
-- 3: draft, to be activated by the admin during the demo
INSERT INTO elections (election_id, title, description, start_time, end_time, status, results_published) VALUES
(1, 'Student Council Election 2026',
    'Annual election for the Student Council President.',
    NOW() - INTERVAL 14 DAY, NOW() - INTERVAL 7 DAY, 'closed', 1),
(2, 'Class Representative Election',
    'Choose the representative who will speak for the class at faculty meetings.',
    NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 30 DAY, 'active', 0),
(3, 'Sports Committee Election',
    'Elect the chairperson of the campus sports committee.',
    NOW() + INTERVAL 2 DAY, NOW() + INTERVAL 20 DAY, 'draft', 0);

-- ---------------- candidates ----------------
INSERT INTO candidates (candidate_id, election_id, full_name, position, manifesto) VALUES
(1, 1, 'Thandi Mokoena',  'Student Council President', 'Improve library opening hours, create a student mental-health day and publish all council budgets online.'),
(2, 1, 'Peter van Wyk',   'Student Council President', 'Introduce affordable campus meals, expand Wi-Fi coverage and set up a student-run recycling programme.'),
(3, 1, 'Lerato Sithole', 'Student Council President', 'Fund more student clubs, build a 24-hour study space and run monthly open forums with management.'),
(4, 2, 'John Banda',      'Class Representative', 'Regular feedback sessions with lecturers, shared study notes and fair group-work allocation.'),
(5, 2, 'Johanna Pillay',  'Class Representative', 'Peer tutoring programme, assessment timetable that avoids clashes and a class welfare fund.'),
(6, 2, 'Sipho Zulu',      'Class Representative', 'Weekly class meetings, a transparent complaints channel and more industry guest speakers.'),
(7, 3, 'Nomsa Radebe',    'Sports Committee Chairperson', 'Upgrade the gym equipment and introduce inter-faculty leagues.'),
(8, 3, 'Kevin Mthembu',   'Sports Committee Chairperson', 'Free sports days for all students and better lighting on the fields.'),
(9, 3, 'Aisha Patel',     'Sports Committee Chairperson', 'Add women-only fitness sessions and fund travel to inter-university events.');

-- ---------------- votes ----------------
-- Election 1 (closed): Thandi 3, Peter 1, Lerato 1
-- Election 2 (open)  : Alice -> Johanna, Bob -> John
INSERT INTO votes (election_id, candidate_id, voter_id, voted_at) VALUES
(1, 1, 2, NOW() - INTERVAL 10 DAY),
(1, 1, 3, NOW() - INTERVAL 10 DAY),
(1, 2, 4, NOW() - INTERVAL 9 DAY),
(1, 1, 5, NOW() - INTERVAL 9 DAY),
(1, 3, 6, NOW() - INTERVAL 8 DAY),
(2, 5, 2, NOW() - INTERVAL 3 HOUR),
(2, 4, 3, NOW() - INTERVAL 1 HOUR);
