<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$pageTitle = 'Add Reading';
$customerId = (int)($_GET['customer'] ?? $_POST['customer_id'] ?? 0);
$previousReading = 0;
$customer = null;
if ($customerId) {
    $stmt = getDb()->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->execute([$customerId]);
    $customer = $stmt->fetch();
    if ($customer) {
        $stmt = getDb()->prepare('SELECT current_reading FROM meter_readings WHERE customer_id = ? ORDER BY reading_date DESC LIMIT 1');
        $stmt->execute([$customerId]);
        $r = $stmt->fetch();
        $previousReading = $r ? (float)$r['current_reading'] : 0;
    }
}
$errors = [];
$price = pricePerUnit();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $currentReading = (float)($_POST['current_reading'] ?? 0);
    $readingDate = $_POST['reading_date'] ?? date('Y-m-d');
    if (!$customerId) $errors[] = 'Select customer';
    else {
        $stmt = getDb()->prepare('SELECT current_reading FROM meter_readings WHERE customer_id = ? ORDER BY reading_date DESC LIMIT 1');
        $stmt->execute([$customerId]);
        $r = $stmt->fetch();
        $previousReading = $r ? (float)$r['current_reading'] : 0;
    }
    if ($currentReading < $previousReading) $errors[] = 'Current cannot be less than previous';
    if (empty($errors)) {
        $usage = $currentReading - $previousReading;
        try {
            $db = getDb();
            $db->beginTransaction();
            $stmt = $db->prepare('INSERT INTO meter_readings (customer_id, previous_reading, current_reading, usage_amount, reading_date, created_by) VALUES (?,?,?,?,?,?)');
            $stmt->execute([$customerId, $previousReading, $currentReading, $usage, $readingDate, userId()]);
            $readingId = $db->lastInsertId();
            $billAmount = $usage * $price;
            $dueDate = date('Y-m-d', strtotime($readingDate.' +30 days'));
            $db->prepare('INSERT INTO bills (customer_id, reading_id, bill_amount, amount_paid, status, due_date) VALUES (?,?,?,0,"unpaid",?)')->execute([$customerId, $readingId, $billAmount, $dueDate]);
            $db->commit();
            redirect(BASE_URL . '/readings', 'Reading and bill created');
        } catch (Throwable $e) { $db->rollBack(); $errors[] = 'Failed'; }
    }
}
$customers = getDb()->query('SELECT id, name, meter_number FROM customers ORDER BY name')->fetchAll();
ob_start();
?>
<div class="card" style="max-width:600px"><div class="card-header">Add Meter Reading</div><div class="card-body">
<?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="POST"><?= csrfField() ?><input type="hidden" name="customer_id" id="cid" value="<?= $customerId ?>">
<div class="mb-3"><label class="form-label">Customer</label><select name="customer_sel" id="custSel" class="form-select" required><option value="">Select</option><?php foreach($customers as $c): ?><option value="<?= $c['id'] ?>" <?= $customerId==$c['id']?'selected':'' ?>><?= e($c['name']) ?> (<?= e($c['meter_number']) ?>)</option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Previous (m3)</label><input type="text" id="prev" class="form-control" readonly value="<?= number_format($previousReading,2) ?>"></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Current (m3) *</label><input type="number" name="current_reading" id="curr" class="form-control" step="0.01" required></div><div class="col-md-6 mb-3"><label class="form-label">Date</label><input type="date" name="reading_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div></div>
<button type="submit" class="btn btn-primary">Add Reading</button> <a href="<?= BASE_URL ?>/readings" class="btn btn-secondary">Cancel</a></form></div></div>
<script>
document.getElementById('custSel').addEventListener('change', function(){ var id=this.value; document.getElementById('cid').value=id; fetch('<?= BASE_URL ?>/api/prev_reading?customer='+id).then(r=>r.json()).then(d=>{ document.getElementById('prev').value=parseFloat(d.prev||0).toFixed(2); }).catch(()=>{}); });
</script>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
