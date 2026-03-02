<?php
/**
 * CEEL MACAAN - Database Configuration
 * PDO Connection with prepared statements support
 */

defined('CEEL_MACAAN') or die('Direct access not permitted');

define('DB_HOST', 'localhost');
define('DB_NAME', 'ceel_macaan_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get PDO connection (singleton)
 * @return PDO
 * @throws PDOException
 */
function getDb(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    return $pdo;
}
