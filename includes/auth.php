<?php
/**
 * CEEL MACAAN - Authentication
 */

defined('CEEL_MACAAN') or die('Direct access not permitted');

/**
 * Check session timeout
 */
function checkSession(): void {
    if (!empty($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        session_start();
        redirect(BASE_URL . '/auth/login', 'Session expired. Please login again.', 'error');
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Is user logged in?
 */
function isLoggedIn(): bool {
    checkSession();
    return !empty($_SESSION['user_id']);
}

/**
 * Require login - redirect if not authenticated
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect(BASE_URL . '/auth/login', 'Please login to continue', 'error');
    }
}

/**
 * Is admin?
 */
function isAdmin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}

/**
 * Require admin
 */
function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        redirect(BASE_URL . '/dashboard', 'Access denied', 'error');
    }
}

/**
 * Current user ID
 */
function userId(): ?int {
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/**
 * Current user data
 */
function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'role' => $_SESSION['role'] ?? 'user',
    ];
}
