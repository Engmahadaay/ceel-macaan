<?php
require_once dirname(__DIR__) . '/init.php';
requireLogin();
$pageTitle = 'Customers';
$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$db = getDb();
$where = $params = [];
if ($search) { $where[] = '(name LIKE ? OR phone LIKE ? OR meter_number LIKE ?)'; $term = '%'.$search.'%'; $params = [$term,$term,$term]; }
$whereClause = $where ? 'WHERE '.implode(' AND ', $where) : '';
$stmt = $db->prepare("SELECT COUNT(*) FROM customers $whereClause");
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$pag = paginate($total, $page);
$params[] = $pag['limit'];
$params[] = $pag['offset'];
$stmt = $db->prepare("SELECT * FROM customers $whereClause ORDER BY name LIMIT ? OFFSET ?");
$stmt->execute($params);
$customers = $stmt->fetchAll();
ob_start();
?>
<div class="card"><div class="card-header d-flex gap-2"><form class="d-flex gap-2" method="GET"><input type="text" name="search" class="form-control" placeholder="Search" value="<?= e($search) ?>" style="max-width:200px"><button type="submit" class="btn btn-primary">Search</button></form><a href="<?= BASE_URL ?>/customers/add" class="btn btn-success ms-auto">Add Customer</a></div>
<div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Name</th><th>Phone</th><th>Meter</th><th>Type</th><th>Created</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($customers as $c): ?><tr><td><?= e($c['name']) ?></td><td><?= e($c['phone']) ?></td><td><?= e($c['meter_number']) ?></td><td><span class="badge bg-secondary"><?= e($c['customer_type']) ?></span></td><td><?= fd($c['created_at']) ?></td><td><a href="<?= BASE_URL ?>/customers/view?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">View</a> <a href="<?= BASE_URL ?>/customers/edit?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a> <?php if(isAdmin()): ?><form method="POST" action="<?= BASE_URL ?>/customers/delete" class="d-inline" onsubmit="return confirm('Delete?');"><?= csrfField() ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Del</button></form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(empty($customers)): ?><tr><td colspan="6" class="text-center text-muted py-4">No customers</td></tr><?php endif; ?></tbody></table></div>
<?php if($pag['pages']>1): ?><div class="card-footer"><a href="?search=<?= e(urlencode($search)) ?>&page=<?= $pag['page']-1 ?>">Prev</a> <?= $pag['page'] ?>/<?= $pag['pages'] ?> <a href="?search=<?= e(urlencode($search)) ?>&page=<?= $pag['page']+1 ?>">Next</a></div><?php endif; ?></div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/includes/layout.php';
