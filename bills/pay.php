<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/bills', 'Invalid', 'error');
$stmt = getDb()->prepare('SELECT b.*, c.name as customer_name FROM bills b JOIN customers c ON b.customer_id = c.id WHERE b.id = ?');
$stmt->execute([$id]);
$bill = $stmt->fetch();
if (!$bill) redirect(BASE_URL . '/bills', 'Not found', 'error');
$balance = $bill['bill_amount'] - $bill['amount_paid'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $balance > 0) {
    requireCsrf();
    $amount = (float)($_POST['amount'] ?? 0);
    $date = $_POST['payment_date'] ?? date('Y-m-d');
    if ($amount <= 0) $errors[] = 'Amount required';
    elseif ($amount > $balance) $errors[] = 'Exceeds balance';
    else {
        $newPaid = $bill['amount_paid'] + $amount;
        $status = $newPaid >= $bill['bill_amount'] ? 'paid' : 'partial';
        getDb()->prepare('INSERT INTO payments (bill_id, amount, payment_date, created_by) VALUES (?,?,?,?)')->execute([$id, $amount, $date, userId()]);
        getDb()->prepare('UPDATE bills SET amount_paid=?, status=? WHERE id=?')->execute([$newPaid, $status, $id]);
        redirect(BASE_URL . '/bills', 'Payment recorded');
    }
}
$pageTitle = 'Record Payment';
ob_start();
?>
<div class="card" style="max-width:500px"><div class="card-header">Record Payment</div><div class="card-body">
<p><strong>Customer:</strong> <?= e($bill['customer_name']) ?></p><p><strong>Balance Due:</strong> <span class="text-danger"><?= money($balance) ?></span></p>
<?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<?php if ($balance > 0): ?><form method="POST"><?= csrfField() ?>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" name="amount" class="form-control" step="0.01" value="<?= $balance ?>" required></div>
<div class="mb-3"><label class="form-label">Date</label><input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
<button type="submit" class="btn btn-primary">Record</button></form><?php else: ?><p class="text-success">Fully paid</p><?php endif; ?>
<a href="<?= BASE_URL ?>/bills" class="btn btn-secondary mt-2">Back</a></div></div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
