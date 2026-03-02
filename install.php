<?php
/**
 * CEEL MACAAN - Installation
 * Run: http://localhost/ceel_macaan/install
 * Delete this file after install!
 */
define('CEEL_MACAAN', true);
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS '.DB_NAME);
    $pdo->exec('USE '.DB_NAME);

    $sql = file_get_contents(__DIR__ . '/database/database.sql');
    $sql = preg_replace('/--.*$/m', '', $sql);
    $stmts = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($stmts as $st) {
        if (!empty($st) && !preg_match('/^(SET|USE)\s/i', $st)) {
            $pdo->exec($st . ';');
        }
    }

    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password, full_name, role) VALUES (?,?,?,?)');
    $stmt->execute(['admin', $hash, 'Administrator', 'admin']);

    $hash2 = password_hash('user123', PASSWORD_DEFAULT);
    $stmt->execute(['user', $hash2, 'Standard User', 'user']);

    echo '<h2>Installation Complete</h2><p>Admin: admin / admin123</p><p>User: user / user123</p><p><a href="'.BASE_URL.'/auth/login">Login</a></p><p style="color:red">Delete install.php!</p>';
} catch (Exception $e) {
    die('Install failed: ' . htmlspecialchars($e->getMessage()));
}
