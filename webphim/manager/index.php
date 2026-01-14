<?php
require_once "includes/auth_manager.php";
require_once "../includes/connect.php";

date_default_timezone_set('Asia/Ho_Chi_Minh');

/* ======================
   FILTER
====================== */
$type  = $_GET['type']  ?? 'day'; // day | month | year
$value = $_GET['value'] ?? date('Y-m-d');

$title = '';
$where = '';
$group = '';
$params = [];
$types  = '';

if ($type === 'day') {
    $title = "Ngày " . date('d/m/Y', strtotime($value));
    $where = "DATE(created_at) = ?";
    $group = "HOUR(created_at)";
    $types = "s";
    $params = [$value];
}

if ($type === 'month') {
    $title = "Tháng " . date('m/Y', strtotime($value));
    $where = "YEAR(created_at)=YEAR(?) AND MONTH(created_at)=MONTH(?)";
    $group = "DATE(created_at)";
    $types = "ss";
    $params = [$value, $value];
}

if ($type === 'year') {
    $title = "Năm " . date('Y', strtotime($value));
    $where = "YEAR(created_at)=YEAR(?)";
    $group = "MONTH(created_at)";
    $types = "s";
    $params = [$value];
}

/* ======================
   DOANH THU
====================== */
$sqlRevenue = "
SELECT IFNULL(SUM(amount),0) AS total_money
FROM payments
WHERE status='success'
AND $where
";

$stmt = mysqli_prepare($conn, $sqlRevenue);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$revenue = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

/* ======================
   GIAO DỊCH (ORDERS)
====================== */
$sqlOrders = "
SELECT COUNT(*) AS total_orders
FROM orders
WHERE status='paid'
AND $where
";

$stmt2 = mysqli_prepare($conn, $sqlOrders);
mysqli_stmt_bind_param($stmt2, $types, ...$params);
mysqli_stmt_execute($stmt2);
$orders = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));

/* ======================
   VÉ ĐÃ BÁN
====================== */
$sqlTickets = "
SELECT COUNT(*) AS total_tickets
FROM tickets
WHERE $where
";

$stmt3 = mysqli_prepare($conn, $sqlTickets);
mysqli_stmt_bind_param($stmt3, $types, ...$params);
mysqli_stmt_execute($stmt3);
$tickets = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt3));

/* ======================
   BIỂU ĐỒ
====================== */
$sqlChart = "
SELECT 
    $group AS label_time,
    SUM(amount) AS total
FROM payments
WHERE status='success'
AND $where
GROUP BY label_time
ORDER BY label_time
";

$stmt4 = mysqli_prepare($conn, $sqlChart);
mysqli_stmt_bind_param($stmt4, $types, ...$params);
mysqli_stmt_execute($stmt4);
$resultChart = mysqli_stmt_get_result($stmt4);

$labels = [];
$totals = [];

while ($row = mysqli_fetch_assoc($resultChart)) {
    $labels[] = $row['label_time'];
    $totals[] = (int)$row['total'];
}

/* ======================
   VIEW
====================== */
ob_start();
?>

<h3 class="fw-bold mb-2">📊 Dashboard Manager</h3>
<p class="text-muted mb-4"><?= $title ?></p>

<form class="row g-3 mb-4">
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="day"   <?= $type=='day'?'selected':'' ?>>Theo ngày</option>
            <option value="month" <?= $type=='month'?'selected':'' ?>>Theo tháng</option>
            <option value="year"  <?= $type=='year'?'selected':'' ?>>Theo năm</option>
        </select>
    </div>

    <div class="col-md-3">
        <input type="date" name="value" value="<?= $value ?>" class="form-control">
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">Lọc dữ liệu</button>
    </div>
</form>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h6>💰 Doanh thu</h6>
            <h3 class="text-primary fw-bold"><?= number_format($revenue['total_money']) ?> đ</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h6>🧾 Giao dịch</h6>
            <h3 class="text-success fw-bold"><?= $orders['total_orders'] ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h6>🎟️ Vé đã bán</h6>
            <h3 class="text-warning fw-bold"><?= $tickets['total_tickets'] ?></h3>
        </div>
    </div>
</div>

<canvas id="revenueChart" height="120"></canvas>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            data: <?= json_encode($totals) ?>,
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: v => v.toLocaleString() + ' đ'
                }
            }
        }
    }
});
</script>

<?php
$content = ob_get_clean();
include "includes/layout.php";
