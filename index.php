<?php
/**
 * CEEL MACAAN - Entry Point
 */
require_once __DIR__ . '/init.php';

if (isLoggedIn()) {
    redirect(BASE_URL . '/dashboard');
} else {
    redirect(BASE_URL . '/auth/login');
}
