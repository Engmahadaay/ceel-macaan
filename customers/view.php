<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/customers', 'Invalid', 'error');

$stmt = getDb()->prepare('SELECT * FROM customers WHERE id = ?');
$stmt->execute([$id]);
$customer = $stmt->fetch();
if (!$customer) redirect(BASE_URL . '/customers', 'Not found', 'error');

$lastReading = getDb()->prepare('SELECT * FROM meter_readings WHERE customer_id = ? ORDER BY reading_date DESC LIMIT 1');
$lastReading->execute([$id]);
$lastReading = $lastReading->fetch();

$bills = getDb()->prepare('SELECT status, SUM(bill_amount - amount_paid) u FROM bills WHERE customer_id = ? AND status IN ("unpaid","partial") GROUP BY status');
$bills->execute([$id]);
$totalDue = 0;
while ($r = $bills->fetch()) $totalDue += $r['u'];

$pageTitle = 'Customer Details';
ob_start();
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span>Customer Details</span>
                <div>
                    <a href="<?= BASE_URL ?>/customers/edit?id=<?= $id ?>" class="btn btn-sm btn-primary">Edit</a>
                    <?php if (isAdmin()): ?>
                    <form method="POST" action="<?= BASE_URL ?>/customers/delete" class="d-inline" onsubmit="return confirm('Delete?');">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless"><tr><th width="140">Name</th><td><?= e($customer['name']) ?></td></tr>
                <tr><th>Phone</th><td><?= e($customer['phone']) ?></td></tr>
                <tr><th>Address</th><td><?= e($customer['address']) ?></td></tr>
                <tr><th>Meter</th><td><?= e($customer['meter_number']) ?></td></tr>
                <tr><th>Type</th><td><span class="badge bg-secondary"><?= e($customer['customer_type']) ?></span></td></tr>
                <tr><th>Created</th><td><?= fd($customer['created_at']) ?></td></tr></table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Last Reading</div>
            <div class="card-body"><?= $lastReading ? number_format($lastReading['current_reading'],2) . ' m³ (' . fd($lastReading['reading_date']) . ')' : 'None' ?></div>
        </div>
        <div class="card">
            <div class="card-header">Balance Due</div>
            <div class="card-body"><strong class="text-danger"><?= money($totalDue) ?></strong><br>
                <a href="<?= BASE_URL ?>/bills?customer=<?= $id ?>" class="btn btn-sm btn-primary mt-2">View Bills</a>
                <a href="<?= BASE_URL ?>/readings/add?customer=<?= $id ?>" class="btn btn-sm btn-outline-primary mt-2">Add Reading</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/includes/layout.php';
