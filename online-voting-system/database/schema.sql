-- =====================================================================
-- Online Voting System - Database Schema (MySQL 5.7+ / MariaDB 10.3+)
-- File: database/schema.sql
--
-- WARNING: running this file DROPS and recreates all tables.
-- Import it BEFORE seed.sql.
--
-- Normalisation (3NF):
--   users       : every column depends only on user_id
--   elections   : every column depends only on election_id
--   candidates  : belongs to exactly one election (election_id FK)
--   votes       : one row per (election, voter); candidate reference
--                 is validated against the same election by a
--                 composite foreign key (see below)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS online_voting_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE online_voting_system;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS votes;
DROP TABLE IF EXISTS candidates;
DROP TABLE IF EXISTS elections;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- users : administrators and registered voters
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username       VARCHAR(50)  NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,          -- output of password_hash()
    role           ENUM('admin','voter') NOT NULL DEFAULT 'voter',
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- elections
--   status            : draft  -> not visible to voters
--                       active -> voting allowed ONLY between start/end
--                       closed -> voting stopped by the administrator
--   results_published : 0/1 flag; voters can see results only when 1
-- ---------------------------------------------------------------------
CREATE TABLE elections (
    election_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title              VARCHAR(150) NOT NULL,
    description        TEXT NULL,
    start_time         DATETIME     NOT NULL,
    end_time           DATETIME     NOT NULL,
    status             ENUM('draft','active','closed') NOT NULL DEFAULT 'draft',
    results_published  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (election_id),
    KEY idx_elections_status (status),
    KEY idx_elections_dates (start_time, end_time),
    CONSTRAINT chk_elections_dates CHECK (end_time > start_time)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- candidates : each candidate belongs to exactly one election
-- ---------------------------------------------------------------------
CREATE TABLE candidates (
    candidate_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    election_id   INT UNSIGNED NOT NULL,
    full_name     VARCHAR(100) NOT NULL,
    position      VARCHAR(100) NOT NULL,
    manifesto     TEXT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (candidate_id),
    -- Needed so that votes can reference (candidate_id, election_id) together.
    UNIQUE KEY uq_candidates_id_election (candidate_id, election_id),
    KEY idx_candidates_election (election_id),
    KEY idx_candidates_name (full_name),
    CONSTRAINT fk_candidates_election
        FOREIGN KEY (election_id) REFERENCES elections (election_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- votes
--   uq_votes_election_voter : a voter can vote only ONCE per election
--   fk_votes_candidate_election : (candidate_id, election_id) must exist
--       together in candidates, so a vote can never point at a candidate
--       from a different election (enforced by the database itself).
-- ---------------------------------------------------------------------
CREATE TABLE votes (
    vote_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    election_id   INT UNSIGNED NOT NULL,
    candidate_id  INT UNSIGNED NOT NULL,
    voter_id      INT UNSIGNED NOT NULL,
    voted_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (vote_id),
    UNIQUE KEY uq_votes_election_voter (election_id, voter_id),
    KEY idx_votes_candidate (candidate_id),
    KEY idx_votes_voter (voter_id),
    CONSTRAINT fk_votes_election
        FOREIGN KEY (election_id) REFERENCES elections (election_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_votes_voter
        FOREIGN KEY (voter_id) REFERENCES users (user_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_votes_candidate_election
        FOREIGN KEY (candidate_id, election_id)
        REFERENCES candidates (candidate_id, election_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
