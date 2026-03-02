<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$pageTitle = 'Bills';
$filter = $_GET['filter'] ?? 'all';
$customerId = (int)($_GET['customer'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$db = getDb();
$where = ['1=1'];
$params = [];
if ($filter !== 'all') { $where[] = 'b.status = ?'; $params[] = $filter; }
if ($customerId) { $where[] = 'b.customer_id = ?'; $params[] = $customerId; }
$whereClause = implode(' AND ', $where);
$stmt = $db->prepare("SELECT COUNT(*) FROM bills b JOIN customers c ON b.customer_id = c.id WHERE $whereClause");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$pag = paginate($total, $page);
$params[] = $pag['limit'];
$params[] = $pag['offset'];
$stmt = $db->prepare("SELECT b.*, c.name as customer_name, mr.reading_date, mr.usage_amount FROM bills b JOIN customers c ON b.customer_id = c.id JOIN meter_readings mr ON b.reading_id = mr.id WHERE $whereClause ORDER BY b.created_at DESC LIMIT ? OFFSET ?");
$stmt->execute($params);
$bills = $stmt->fetchAll();
function statusBadge($s) { $c = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success']; return '<span class="badge bg-'.($c[$s]??'secondary').'">'.ucfirst($s).'</span>'; }
ob_start();
?>
<div class="card"><div class="card-header d-flex flex-wrap gap-2"><form class="d-flex gap-2" method="GET"><?php if($customerId): ?><input type="hidden" name="customer" value="<?= $customerId ?>"><?php endif; ?><select name="filter" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()"><option value="all" <?= $filter==='all'?'selected':'' ?>>All</option><option value="unpaid" <?= $filter==='unpaid'?'selected':'' ?>>Unpaid</option><option value="partial" <?= $filter==='partial'?'selected':'' ?>>Partial</option><option value="paid" <?= $filter==='paid'?'selected':'' ?>>Paid</option></select></form></div><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Bill#</th><th>Customer</th><th>Date</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach ($bills as $b): $bal = $b['bill_amount'] - $b['amount_paid']; ?><tr><td>#<?= $b['id'] ?></td><td><?= e($b['customer_name']) ?></td><td><?= fd($b['reading_date']) ?></td><td><?= money($b['bill_amount']) ?></td><td><?= money($b['amount_paid']) ?></td><td><?= money($bal) ?></td><td><?= statusBadge($b['status']) ?></td><td><a href="<?= BASE_URL ?>/bills/pay?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">Pay</a> <a href="<?= BASE_URL ?>/bills/invoice?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank">Invoice</a></td></tr><?php endforeach; ?><?php if(empty($bills)): ?><tr><td colspan="8" class="text-center text-muted py-4">No bills</td></tr><?php endif; ?></tbody></table></div><?php if($pag['pages']>1): ?><div class="card-footer"><a href="?filter=<?= e($filter) ?>&customer=<?= $customerId ?>&page=<?= $pag['page']-1 ?>">Prev</a> <?= $pag['page'] ?>/<?= $pag['pages'] ?> <a href="?filter=<?= e($filter) ?>&customer=<?= $customerId ?>&page=<?= $pag['page']+1 ?>">Next</a></div><?php endif; ?></div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
