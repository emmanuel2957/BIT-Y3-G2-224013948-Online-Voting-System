<?php
/**
 * File: app/models/Candidate.php
 * Purpose: database access for the `candidates` table (CRUD + search).
 * Used by: CandidateController, VoteController, public/api/candidates.php.
 */
class Candidate
{
    /** All candidates with their election title; optional filter by election. */
    public static function all(?int $electionId = null): array
    {
        $sql = 'SELECT c.*, e.title AS election_title, e.status AS election_status
                FROM candidates c
                JOIN elections e ON e.election_id = c.election_id';
        $params = [];
        if ($electionId !== null) {
            $sql .= ' WHERE c.election_id = ?';
            $params[] = $electionId;
        }
        $sql .= ' ORDER BY e.title ASC, c.full_name ASC';
        $st = Database::connection()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM candidates WHERE candidate_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /**
     * Candidates of one election, optionally filtered by a search text
     * (matches name, position or manifesto). Used by the page AND by the JSON API.
     */
    public static function forElection(int $electionId, string $search = ''): array
    {
        $sql = 'SELECT candidate_id, election_id, full_name, position, manifesto
                FROM candidates WHERE election_id = ?';
        $params = [$electionId];
        if ($search !== '') {
            $sql .= ' AND (full_name LIKE ? OR position LIKE ? OR manifesto LIKE ?)';
            $like = '%' . addcslashes($search, '%_\\') . '%';   // treat % and _ literally
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY full_name ASC';
        $st = Database::connection()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Does this candidate belong to this election? */
    public static function belongsToElection(int $candidateId, int $electionId): bool
    {
        $st = Database::connection()->prepare(
            'SELECT 1 FROM candidates WHERE candidate_id = ? AND election_id = ?'
        );
        $st->execute([$candidateId, $electionId]);
        return (bool) $st->fetchColumn();
    }

    public static function create(int $electionId, string $name, string $position, string $manifesto): int
    {
        $st = Database::connection()->prepare(
            'INSERT INTO candidates (election_id, full_name, position, manifesto) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$electionId, $name, $position, $manifesto]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, string $name, string $position, string $manifesto): void
    {
        $st = Database::connection()->prepare(
            'UPDATE candidates SET full_name = ?, position = ?, manifesto = ? WHERE candidate_id = ?'
        );
        $st->execute([$name, $position, $manifesto, $id]);
    }

    public static function delete(int $id): void
    {
        $st = Database::connection()->prepare('DELETE FROM candidates WHERE candidate_id = ?');
        $st->execute([$id]);
    }
}
