<?php
require_once dirname(__DIR__) . '/init.php';
requireAdmin();
$pageTitle = 'Settings';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $name = trim($_POST['company_name'] ?? '');
    $price = trim($_POST['price_per_unit'] ?? '');
    $currency = trim($_POST['currency'] ?? '');
    if (empty($name)) $errors[] = 'Company name required';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Invalid price';
    if (empty($errors)) {
        setSetting('company_name', $name);
        setSetting('price_per_unit', $price);
        setSetting('currency', $currency);
        redirect(BASE_URL . '/settings', 'Settings saved');
    }
}
$companyName = getSetting('company_name') ?? 'CEEL MACAAN';
$pricePerUnit = getSetting('price_per_unit') ?? '2.50';
$currency = getSetting('currency') ?? 'USD';
ob_start();
?>
<div class="card" style="max-width:500px"><div class="card-header">Settings</div><div class="card-body">
<?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="POST"><?= csrfField() ?>
<div class="mb-3"><label class="form-label">Company Name</label><input type="text" name="company_name" class="form-control" value="<?= e($companyName) ?>" required></div>
<div class="mb-3"><label class="form-label">Price Per Unit</label><input type="number" name="price_per_unit" class="form-control" step="0.01" value="<?= e($pricePerUnit) ?>" required></div>
<div class="mb-3"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="<?= e($currency) ?>"></div>
<button type="submit" class="btn btn-primary">Save</button></form></div></div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
