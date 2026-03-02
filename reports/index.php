<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$pageTitle = 'Reports';
$type = $_GET['type'] ?? 'income';
$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');
$export = !empty($_GET['export']);
$db = getDb();
$rows = [];
$total = 0;
if ($type === 'income') {
    $stmt = $db->prepare('SELECT p.payment_date, p.amount, c.name as customer_name FROM payments p JOIN bills b ON p.bill_id = b.id JOIN customers c ON b.customer_id = c.id WHERE p.payment_date BETWEEN ? AND ? ORDER BY p.payment_date DESC');
    $stmt->execute([$start, $end]);
    $rows = $stmt->fetchAll();
    $total = array_sum(array_column($rows, 'amount'));
} elseif ($type === 'unpaid') {
    $stmt = $db->prepare('SELECT b.id, c.name, c.meter_number, b.bill_amount, b.amount_paid, (b.bill_amount-b.amount_paid) as balance, b.due_date FROM bills b JOIN customers c ON b.customer_id = c.id WHERE b.status IN ("unpaid","partial") AND b.due_date BETWEEN ? AND ?');
    $stmt->execute([$start, $end]);
    $rows = $stmt->fetchAll();
    $total = array_sum(array_column($rows, 'balance'));
} else {
    $stmt = $db->prepare('SELECT mr.reading_date, c.name, c.meter_number, mr.previous_reading, mr.current_reading, mr.usage_amount FROM meter_readings mr JOIN customers c ON mr.customer_id = c.id WHERE mr.reading_date BETWEEN ? AND ? ORDER BY mr.reading_date DESC');
    $stmt->execute([$start, $end]);
    $rows = $stmt->fetchAll();
    $total = array_sum(array_column($rows, 'usage_amount'));
}
if ($export) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report.csv"');
    $out = fopen('php://output', 'w');
    if ($type === 'income') { fputcsv($out, ['Date','Customer','Amount']); foreach($rows as $r) fputcsv($out, [$r['payment_date'], $r['customer_name'], $r['amount']]); }
    elseif ($type === 'unpaid') { fputcsv($out, ['ID','Customer','Balance','Due']); foreach($rows as $r) fputcsv($out, [$r['id'], $r['name'], $r['balance'], $r['due_date']]); }
    else { fputcsv($out, ['Date','Customer','Usage']); foreach($rows as $r) fputcsv($out, [$r['reading_date'], $r['name'], $r['usage_amount']]); }
    fclose($out);
    exit;
}
ob_start();
?>
<div class="card"><div class="card-header"><form class="row g-2 align-items-end" method="GET"><div class="col-auto"><select name="type" class="form-select" onchange="this.form.submit()"><option value="income" <?= $type==='income'?'selected':'' ?>>Income</option><option value="unpaid" <?= $type==='unpaid'?'selected':'' ?>>Unpaid</option><option value="usage" <?= $type==='usage'?'selected':'' ?>>Usage</option></select></div><div class="col-auto"><input type="date" name="start" class="form-control" value="<?= e($start) ?>"></div><div class="col-auto"><input type="date" name="end" class="form-control" value="<?= e($end) ?>"></div><div class="col-auto"><button type="submit" class="btn btn-primary">Generate</button></div><div class="col-auto"><a href="?type=<?= e($type) ?>&start=<?= e($start) ?>&end=<?= e($end) ?>&export=1" class="btn btn-success">Export CSV</a></div></form></div><div class="card-body"><h5>Total: <?= $type==='usage' ? number_format($total,2).' m3' : money($total) ?></h5><table class="table"><thead><tr><?php if($type==='income'): ?><th>Date</th><th>Customer</th><th>Amount</th><?php elseif($type==='unpaid'): ?><th>ID</th><th>Customer</th><th>Balance</th><?php else: ?><th>Date</th><th>Customer</th><th>Usage</th><?php endif; ?></tr></thead><tbody><?php foreach($rows as $r): ?><tr><?php if($type==='income'): ?><td><?= fd($r['payment_date']) ?></td><td><?= e($r['customer_name']) ?></td><td><?= money($r['amount']) ?></td><?php elseif($type==='unpaid'): ?><td>#<?= $r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= money($r['balance']) ?></td><?php else: ?><td><?= fd($r['reading_date']) ?></td><td><?= e($r['name']) ?></td><td><?= number_format($r['usage_amount'],2) ?> m3</td><?php endif; ?></tr><?php endforeach; ?><?php if(empty($rows)): ?><tr><td colspan="3" class="text-muted">No data</td></tr><?php endif; ?></tbody></table></div></div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
