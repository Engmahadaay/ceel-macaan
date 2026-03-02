<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
requireAdmin();
requireCsrf();

$id = (int)($_POST['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/customers', 'Invalid', 'error');

getDb()->prepare('DELETE FROM customers WHERE id = ?')->execute([$id]);
redirect(BASE_URL . '/customers', 'Deleted');
