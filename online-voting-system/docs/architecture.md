# Architecture and Database Design

## 1. Architecture (MVC-inspired, plain PHP)

```
Browser
  │  HTTP request  (e.g. /voter/vote.php)
  ▼
public/*.php  ──►  "front script": loads app/init.php, runs the access guard
  │                 (require_role('voter')) and calls ONE controller method
  ▼
app/controllers/*Controller.php   validates input, checks CSRF, applies business rules
  │
  ▼
app/models/*.php                  the ONLY place with SQL (PDO prepared statements)
  │
  ▼
MySQL (online_voting_system)

Controller returns data  ──►  render('voter/election', $data)
                              views/layouts/header.php + views/voter/election.php + footer.php
```

| Layer | Folder | Responsibility |
|-------|--------|----------------|
| Routes / front scripts | `public/` | One file per page. Guard + controller call. |
| Controllers | `app/controllers/` | Validation, CSRF, redirects, flash messages. |
| Models | `app/models/` | SQL, transactions, business rules about data. |
| Views | `views/` | HTML with `e()` escaping. No SQL. |
| Helpers | `app/helpers/` | auth/session, CSRF, validation, small utilities. |
| Assets | `public/assets/` | CSS, JavaScript. |
| API | `public/api/candidates.php` | JSON endpoint used by Fetch live search. |

## 2. Entity Relationship Diagram

```
┌──────────────┐        ┌──────────────────┐        ┌────────────────────┐
│    users     │        │     elections    │        │     candidates     │
├──────────────┤        ├──────────────────┤        ├────────────────────┤
│ PK user_id   │        │ PK election_id   │ 1    N │ PK candidate_id    │
│ username     │        │ title            │◄───────┤ FK election_id     │
│ UQ email     │        │ description      │        │ full_name          │
│ password_hash│        │ start_time       │        │ position           │
│ role         │        │ end_time         │        │ manifesto          │
│ created_at   │        │ status           │        │ created_at         │
└──────┬───────┘        │ results_published│        │ UQ(candidate_id,   │
       │ 1              │ created_at       │        │    election_id)    │
       │                └────────┬─────────┘        └─────────┬──────────┘
       │                         │ 1                          │ 1
       │ N                       │ N                          │ N
       │               ┌─────────▼────────────────────────────▼───┐
       └──────────────►│                  votes                   │
                       ├──────────────────────────────────────────┤
                       │ PK vote_id                               │
                       │ FK election_id  ─► elections             │
                       │ FK candidate_id ┐ composite FK           │
                       │    (candidate_id, election_id)           │
                       │        ─► candidates(candidate_id,       │
                       │                       election_id)       │
                       │ FK voter_id     ─► users                 │
                       │ voted_at                                 │
                       │ UQ (election_id, voter_id)  ◄─ one vote  │
                       └──────────────────────────────────────────┘
```

Relationships
- One **election** has many **candidates** (`candidates.election_id`, ON DELETE CASCADE).
- One **user** (voter) casts many **votes**, but at most one per election (`UNIQUE(election_id, voter_id)`).
- A **vote** points to a candidate **and** the election together. The composite foreign key
  `(candidate_id, election_id)` guarantees the candidate belongs to the same election, enforced by MySQL itself.
- `votes` uses ON DELETE RESTRICT: an election, voter or candidate that already has votes cannot be deleted.

### Third Normal Form
Every non-key column depends on the key, the whole key and nothing but the key.
No derived data is stored (vote totals are calculated with `COUNT()`), no repeating groups,
and there are no transitive dependencies (election data is not repeated in `candidates` or `votes`).

### Indexes
`users.email` (unique), `users.role`, `elections.status`, `elections.(start_time,end_time)`,
`candidates.election_id`, `candidates.full_name`, `votes.(election_id,voter_id)` (unique),
`votes.candidate_id`, `votes.voter_id`.

Added beyond the required columns (documented extensions): `elections.description`
and `elections.results_published` (needed for "publish results" and a readable election page).

## 3. Election lifecycle

```
 draft ──activate──► active ──close──► closed ──publish──► results visible to voters
   ▲                   │  ▲               │
   └──revert (0 votes)─┘  └────reopen─────┘ (only while unpublished and end time not passed)
```
Voting is accepted ONLY when `status = 'active'` AND `start_time <= now <= end_time`.
An active election whose end time has passed is shown as "Ended" and is treated as finished.

## 4. Ballot secrecy

Implemented controls
- No page or query returns the pair (voter → candidate). Voter pages show only *that* a vote was cast
  (reference number + time). Admin pages show turnout and per-candidate totals, never individual choices.
- The vote confirmation page deliberately does not display the chosen candidate.
- Results are hidden until the election has finished, and shown to voters only after the admin publishes them.

Limitations of this simplified academic design
- The `votes` table stores `voter_id` and `candidate_id` in the same row (required by the assignment's
  schema and by `UNIQUE(election_id, voter_id)`). Anyone with direct database access could link them.
- Timestamps and sequential `vote_id`s could in theory help correlate a voter with a ballot.

How a production system would improve this
1. Split into two tables: a **voter roll / participation** table (`election_id, voter_id`, unique) and an
   anonymous **ballots** table (`election_id, candidate_id`) with no voter reference and no individual timestamp,
   written in the same transaction (and shuffled / given random ids).
2. Use cryptographic techniques: blind signatures or homomorphic / end-to-end verifiable tallying,
   so voters can verify their ballot was counted without revealing it.
3. Restrict database access, encrypt backups, audit-log administrator actions, add rate limiting,
   mandatory HTTPS, multi-factor authentication and independent security review.
