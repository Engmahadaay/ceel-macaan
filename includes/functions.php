<?php
/**
 * CEEL MACAAN - Helper Functions
 */

defined('CEEL_MACAAN') or die('Direct access not permitted');

/**
 * Escape output for XSS prevention
 */
function e(?string $str): string {
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect with optional flash message
 */
function redirect(string $url, ?string $msg = null, string $type = 'success'): void {
    if ($msg !== null) {
        $_SESSION['flash'] = ['message' => $msg, 'type' => $type];
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Get and clear flash message
 */
function flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/**
 * Format currency
 */
function money(float $amount, ?string $currency = null): string {
    $currency = $currency ?? getSetting('currency') ?? 'USD';
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Format date
 */
function fd(?string $date): string {
    return empty($date) ? '-' : date('M d, Y', strtotime($date));
}

/**
 * Get setting value
 */
function getSetting(string $key): ?string {
    static $cache = null;
    if ($cache === null) {
        try {
            $stmt = getDb()->query('SELECT setting_key, setting_value FROM settings');
            $cache = [];
            while ($r = $stmt->fetch()) {
                $cache[$r['setting_key']] = $r['setting_value'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? null;
}

/**
 * Update setting
 */
function setSetting(string $key, string $value): bool {
    try {
        $stmt = getDb()->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?');
        return $stmt->execute([$value, $key]);
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * Get price per unit
 */
function pricePerUnit(): float {
    return (float) (getSetting('price_per_unit') ?? 2.50);
}

/**
 * Pagination
 */
function paginate(int $total, int $page = 1): array {
    $perPage = ITEMS_PER_PAGE;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    return [
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'limit' => $perPage,
        'offset' => ($page - 1) * $perPage,
    ];
}

/**
 * Validate required fields
 */
function validate(array $data, array $fields): array {
    $err = [];
    foreach ($fields as $f) {
        if (empty(trim((string) ($data[$f] ?? '')))) {
            $err[$f] = ucfirst(str_replace('_', ' ', $f)) . ' is required';
        }
    }
    return $err;
}
