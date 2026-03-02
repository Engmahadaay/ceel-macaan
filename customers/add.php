<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();

$pageTitle = 'Add Customer';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $meter_number = trim($_POST['meter_number'] ?? '');
    $customer_type = in_array($_POST['customer_type'] ?? '', ['house','business']) ? $_POST['customer_type'] : 'house';

    $errors = validate($_POST, ['name','phone','address','meter_number']);

    if (empty($errors)) {
        try {
            $stmt = getDb()->prepare('SELECT id FROM customers WHERE meter_number = ?');
            $stmt->execute([$meter_number]);
            if ($stmt->fetch()) $errors['meter_number'] = 'Meter number exists';
        } catch (Throwable $e) { $errors[] = 'Error'; }
    }

    if (empty($errors)) {
        try {
            getDb()->prepare('INSERT INTO customers (name, phone, address, meter_number, customer_type) VALUES (?,?,?,?,?)')
                ->execute([$name, $phone, $address, $meter_number, $customer_type]);
            redirect(BASE_URL . '/customers', 'Customer added');
        } catch (Throwable $e) {
            redirect(BASE_URL . '/customers/add', 'Failed to add', 'error');
        }
    }
}

ob_start();
?>
<div class="card" style="max-width:600px">
    <div class="card-header">Add Customer</div>
    <div class="card-body">
        <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
        <form method="POST">
            <?= csrfField() ?>
            <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Phone *</label><input type="text" name="phone" class="form-control" required value="<?= e($_POST['phone'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Address *</label><textarea name="address" class="form-control" rows="2" required><?= e($_POST['address'] ?? '') ?></textarea></div>
            <div class="mb-3"><label class="form-label">Meter Number *</label><input type="text" name="meter_number" class="form-control" required value="<?= e($_POST['meter_number'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Type</label><select name="customer_type" class="form-select"><option value="house">House</option><option value="business">Business</option></select></div>
            <button type="submit" class="btn btn-primary">Add</button>
            <a href="<?= BASE_URL ?>/customers" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
