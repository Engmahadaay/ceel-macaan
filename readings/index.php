<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$pageTitle = 'Readings';
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$db = getDb();
$where = $params = [];
if ($search) {
    $where[] = '(c.name LIKE ? OR c.meter_number LIKE ?)';
    $term = '%' . $search . '%';
    $params = [$term, $term];
}
$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$stmt = $db->prepare("SELECT COUNT(*) FROM meter_readings mr JOIN customers c ON mr.customer_id = c.id $whereClause");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$pag = paginate($total, $page);
$params[] = $pag['limit'];
$params[] = $pag['offset'];
$stmt = $db->prepare("SELECT mr.*, c.name as customer_name, c.meter_number FROM meter_readings mr JOIN customers c ON mr.customer_id = c.id $whereClause ORDER BY mr.reading_date DESC, mr.id DESC LIMIT ? OFFSET ?");
$stmt->execute($params);
$readings = $stmt->fetchAll();
ob_start();
?>
<div class="card">
    <div class="card-header d-flex gap-2 flex-wrap">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Search by name or meter" value="<?= e($search) ?>" style="max-width:220px">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <a href="<?= BASE_URL ?>/readings/add" class="btn btn-success ms-auto">Add Reading</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Meter</th>
                    <th>Previous</th>
                    <th>Current</th>
                    <th>Usage (m³)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($readings as $r): ?>
                <tr>
                    <td><?= fd($r['reading_date']) ?></td>
                    <td><?= e($r['customer_name']) ?></td>
                    <td><?= e($r['meter_number']) ?></td>
                    <td><?= number_format((float)$r['previous_reading'], 2) ?></td>
                    <td><?= number_format((float)$r['current_reading'], 2) ?></td>
                    <td><?= number_format((float)$r['usage_amount'], 2) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/bills?customer=<?= $r['customer_id'] ?>" class="btn btn-sm btn-outline-primary">View Bills</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($readings)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No readings yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pag['pages'] > 1): ?>
    <div class="card-footer">
        <a href="?search=<?= e(urlencode($search)) ?>&page=<?= $pag['page'] - 1 ?>">Prev</a>
        <?= $pag['page'] ?> / <?= $pag['pages'] ?>
        <a href="?search=<?= e(urlencode($search)) ?>&page=<?= $pag['page'] + 1 ?>">Next</a>
    </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
