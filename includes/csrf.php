<?php
/**
 * CEEL MACAAN - CSRF Protection
 */

defined('CEEL_MACAAN') or die('Direct access not permitted');

function csrfToken(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrfField(): string {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): bool {
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return !empty($token) && hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token);
}

function requireCsrf(): void {
    if (!verifyCsrf()) {
        redirect(BASE_URL . '/dashboard', 'Invalid request. Please try again.', 'error');
    }
}
