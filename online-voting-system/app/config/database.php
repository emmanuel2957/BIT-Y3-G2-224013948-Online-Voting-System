<?php
/**
 * File: app/config/database.php
 * Purpose: PDO connection to MySQL (single shared connection).
 * Used by: every model through Database::connection().
 *
 * XAMPP defaults: user "root" with an empty password. CHANGE THESE for any real deployment.
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'online_voting_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Database
{
    private static ?PDO $pdo = null;

    /** Returns the shared PDO connection, creating it on first use. */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
                 . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw on SQL errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                    // real prepared statements
                // Make MySQL use the same UTC offset as PHP so NOW() and PHP dates agree.
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '" . date('P') . "'",
            ];

            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Log the real reason, but never show credentials/details to the visitor.
                error_log('Database connection failed: ' . $e->getMessage());
                throw new RuntimeException('Database connection failed.');
            }
        }
        return self::$pdo;
    }
}
