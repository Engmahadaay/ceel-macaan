<?php
/**
 * CEEL MACAAN - Dashboard
 */
require_once dirname(__DIR__) . '/init.php';
requireLogin();

$pageTitle = 'Dashboard';

try {
    $db = getDb();

    $totalCustomers = $db->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    $monthlyIncome = $db->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())")->fetchColumn();
    $totalUnpaid = $db->query("SELECT COALESCE(SUM(bill_amount - amount_paid), 0) FROM bills WHERE status IN ('unpaid', 'partial')")->fetchColumn();
    $monthlyUsage = $db->query("SELECT COALESCE(SUM(usage_amount), 0) FROM meter_readings WHERE MONTH(reading_date) = MONTH(CURDATE()) AND YEAR(reading_date) = YEAR(CURDATE())")->fetchColumn();

    $chartStmt = $db->query("SELECT DATE_FORMAT(payment_date, '%Y-%m') m, SUM(amount) t FROM payments WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY m ORDER BY m");
    $chartData = $chartStmt->fetchAll();

    $months = [];
    $values = [];
    for ($i = 5; $i >= 0; $i--) {
        $m = date('Y-m', strtotime("-$i months"));
        $months[] = date('M Y', strtotime($m . '-01'));
        $v = 0;
        foreach ($chartData as $r) {
            if ($r['m'] === $m) { $v = (float) $r['t']; break; }
        }
        $values[] = $v;
    }

    $recentPayments = $db->query("
        SELECT p.amount, p.payment_date, c.name as customer_name
        FROM payments p
        JOIN bills b ON p.bill_id = b.id
        JOIN customers c ON b.customer_id = c.id
        ORDER BY p.created_at DESC LIMIT 8
    ")->fetchAll();
} catch (Throwable $e) {
    $totalCustomers = $monthlyIncome = $totalUnpaid = $monthlyUsage = 0;
    $months = $values = [];
    $recentPayments = [];
}

ob_start();
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Customers</h6>
                <h3><?= number_format($totalCustomers) ?></h3>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Monthly Income</h6>
                <h3><?= money($monthlyIncome) ?></h3>
                <i class="bi bi-currency-dollar stat-icon text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Unpaid</h6>
                <h3><?= money($totalUnpaid) ?></h3>
                <i class="bi bi-exclamation-triangle stat-icon text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Monthly Usage (m³)</h6>
                <h3><?= number_format($monthlyUsage, 1) ?></h3>
                <i class="bi bi-droplet stat-icon text-info"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Income (Last 6 Months)</div>
            <div class="card-body">
                <canvas id="incomeChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Payments</span>
                <a href="<?= BASE_URL ?>/bills" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($recentPayments as $p): ?>
                <div class="list-group-item d-flex justify-content-between">
                    <span><?= e($p['customer_name']) ?></span>
                    <span><?= money($p['amount']) ?></span>
                </div>
                <div class="list-group-item py-1 small text-muted"><?= fd($p['payment_date']) ?></div>
                <?php endforeach; ?>
                <?php if (empty($recentPayments)): ?>
                <div class="list-group-item text-muted">No payments yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('incomeChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [{ label: 'Income', data: <?= json_encode($values) ?>, backgroundColor: 'rgba(13, 110, 253, 0.7)' }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }
});
</script>
<?php
$content = ob_get_clean();
$scripts = '';
require dirname(__DIR__) . '/includes/layout.php';
