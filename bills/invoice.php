<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
if (!$id) die('Invalid');
$stmt = getDb()->prepare('SELECT b.*, c.name as customer_name, c.address, c.phone, c.meter_number, mr.current_reading, mr.previous_reading, mr.usage_amount, mr.reading_date FROM bills b JOIN customers c ON b.customer_id = c.id JOIN meter_readings mr ON b.reading_id = mr.id WHERE b.id = ?');
$stmt->execute([$id]);
$bill = $stmt->fetch();
if (!$bill) die('Not found');
$stmt = getDb()->prepare('SELECT * FROM payments WHERE bill_id = ? ORDER BY payment_date');
$stmt->execute([$id]);
$payments = $stmt->fetchAll();
$balance = $bill['bill_amount'] - $bill['amount_paid'];
$company = getSetting('company_name') ?? 'CEEL MACAAN';
$price = pricePerUnit();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice #<?= $id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
<h2><?= e($company) ?></h2>
<p>Invoice #<?= $id ?></p>
<hr>
<div class="row">
<div class="col-6"><strong>Bill To:</strong><br><?= e($bill['customer_name']) ?><br><?= nl2br(e($bill['address'])) ?><br><?= e($bill['phone']) ?><br>Meter: <?= e($bill['meter_number']) ?></div>
<div class="col-6 text-end">Due: <?= fd($bill['due_date']) ?><br>Status: <?= ucfirst($bill['status']) ?></div>
</div>
<table class="table table-bordered mt-4">
<thead><tr><th>Description</th><th>Prev</th><th>Current</th><th>Usage</th><th>Amount</th></tr></thead>
<tbody>
<tr>
<td>Water - <?= fd($bill['reading_date']) ?></td>
<td><?= number_format($bill['previous_reading'],2) ?></td>
<td><?= number_format($bill['current_reading'],2) ?></td>
<td><?= number_format($bill['usage_amount'],2) ?> m3</td>
<td><?= money($bill['bill_amount']) ?></td>
</tr>
</tbody>
</table>
<p>Paid: <?= money($bill['amount_paid']) ?> | Balance: <?= money($balance) ?></p>
<button onclick="window.print()" class="btn btn-primary">Print</button>
<a href="<?= BASE_URL ?>/bills" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
