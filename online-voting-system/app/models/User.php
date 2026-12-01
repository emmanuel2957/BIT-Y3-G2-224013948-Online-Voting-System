<?php
/**
 * File: app/models/User.php
 * Purpose: database access for the `users` table (PDO prepared statements only).
 * Used by: AuthController, AdminController.
 */
class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = Database::connection()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $st = Database::connection()->prepare('SELECT 1 FROM users WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        return (bool) $st->fetchColumn();
    }

    /** Register a new VOTER. The role is fixed here so users can never self-register as admin. */
    public static function createVoter(string $username, string $email, string $plainPassword): int
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $st = Database::connection()->prepare(
            "INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'voter')"
        );
        $st->execute([$username, $email, $hash]);
        return (int) Database::connection()->lastInsertId();
    }

    /**
     * List voters for the admin, with the NUMBER of elections each has voted in.
     * (Never selects which candidate they chose - ballot secrecy.)
     */
    public static function listVoters(string $search = ''): array
    {
        $sql = "SELECT u.user_id, u.username, u.email, u.created_at,
                       COUNT(v.vote_id) AS elections_voted
                FROM users u
                LEFT JOIN votes v ON v.voter_id = u.user_id
                WHERE u.role = 'voter'";
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (u.username LIKE ? OR u.email LIKE ?)';
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $params = [$like, $like];
        }
        $sql .= ' GROUP BY u.user_id, u.username, u.email, u.created_at ORDER BY u.created_at DESC';
        $st = Database::connection()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }
}
