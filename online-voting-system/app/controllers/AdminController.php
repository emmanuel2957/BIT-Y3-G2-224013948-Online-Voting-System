<?php
/**
 * File: app/controllers/AdminController.php
 * Purpose: admin dashboard statistics, registered voters list, voting activity monitor.
 * Used by: public/admin/dashboard.php, voters.php, activity.php.
 */
class AdminController
{
    /** Dashboard cards, calculated with SQL aggregate queries. */
    public static function dashboard(): array
    {
        $now = Election::now();
        $sql = "SELECT
                  (SELECT COUNT(*) FROM users WHERE role = 'voter')              AS total_voters,
                  (SELECT COUNT(*) FROM elections)                               AS total_elections,
                  (SELECT COUNT(*) FROM elections
                     WHERE status = 'active' AND start_time <= :n1 AND end_time >= :n2) AS active_elections,
                  (SELECT COUNT(*) FROM elections
                     WHERE status = 'closed' OR (status = 'active' AND end_time < :n3))  AS completed_elections,
                  (SELECT COUNT(*) FROM candidates)                              AS total_candidates,
                  (SELECT COUNT(*) FROM votes)                                   AS total_votes";
        $st = Database::connection()->prepare($sql);
        $st->execute([':n1' => $now, ':n2' => $now, ':n3' => $now]);

        return [
            'pageTitle' => 'Admin Dashboard',
            'stats'     => $st->fetch(),
            'turnout'   => Vote::turnoutPerElection(),
            'activity'  => Vote::recentActivity(5),
        ];
    }

    public static function voters(): array
    {
        $search = clean($_GET['search'] ?? '');
        if (str_len($search) > 100) {
            $search = mb_substr($search, 0, 100, 'UTF-8');
        }
        return [
            'pageTitle' => 'Registered Voters',
            'voters'    => User::listVoters($search),
            'search'    => $search,
        ];
    }

    public static function activity(): array
    {
        return [
            'pageTitle' => 'Voting Activity',
            'turnout'   => Vote::turnoutPerElection(),
            'activity'  => Vote::recentActivity(100),
        ];
    }
}
