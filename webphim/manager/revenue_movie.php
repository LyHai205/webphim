<?php
require_once "includes/auth_manager.php";
require_once "../includes/connect.php";

date_default_timezone_set('Asia/Ho_Chi_Minh');

/* ======================
   FILTER
====================== */
$type  = $_GET['type']  ?? 'day';
$value = $_GET['value'] ?? date('Y-m-d');

$params = [];
$types  = '';

switch ($type) {

    case 'month':
        $title = "Tháng " . date('m/Y', strtotime($value));
        $where = "p.created_at BETWEEN 
                  CONCAT(DATE_FORMAT(?, '%Y-%m-01'), ' 00:00:00')
                  AND LAST_DAY(?) + INTERVAL 1 DAY - INTERVAL 1 SECOND";
        $types = "ss";
        $params = [$value, $value];
        break;

    case 'year':
        $title = "Năm " . date('Y', strtotime($value));
        $where = "p.created_at BETWEEN 
                  CONCAT(YEAR(?), '-01-01 00:00:00')
                  AND CONCAT(YEAR(?), '-12-31 23:59:59')";
        $types = "ss";
        $params = [$value, $value];
        break;

    default: // day
        $title = "Ngày " . date('d/m/Y', strtotime($value));
        $where = "p.created_at BETWEEN 
                  CONCAT(?, ' 00:00:00')
                  AND CONCAT(?, ' 23:59:59')";
        $types = "ss";
        $params = [$value, $value];
}

/* ======================
   DOANH THU THEO PHIM
====================== */
$sql = "
SELECT 
    m.id AS movie_id,
    m.title AS movie_title,
    COUNT(p.id) AS total_tickets,
    SUM(p.amount) AS total_revenue
FROM payments p
JOIN tickets t ON p.ticket_id = t.id
JOIN showtimes s ON t.showtime_id = s.id
JOIN movies m ON s.movie_id = m.id
WHERE p.status = 'success'
AND $where
GROUP BY m.id
ORDER BY total_revenue DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

/* ======================
   CONTENT
====================== */
ob_start();
?>

<h3 class="fw-bold mb-2">🎬 Doanh thu theo phim</h3>
<p class="text-muted mb-4"><?= $title ?></p>

<div class="card p-3 mb-4 shadow-sm rounded-4">
    <form class="row g-3">
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="day" <?= $type=='day'?'selected':'' ?>>Theo ngày</option>
                <option value="month" <?= $type=='month'?'selected':'' ?>>Theo tháng</option>
                <option value="year" <?= $type=='year'?'selected':'' ?>>Theo năm</option>
            </select>
        </div>

        <div class="col-md-3">
            <input type="date" name="value" value="<?= $value ?>" class="form-control">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100">
                <i class="bi bi-filter"></i> Lọc
            </button>
        </div>
    </form>
</div>

<div class="card shadow rounded-4">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Phim</th>
                    <th class="text-center">Số vé</th>
                    <th class="text-end">Doanh thu</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Không có dữ liệu
                    </td>
                </tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="fw-semibold">
                        <?= htmlspecialchars($row['movie_title']) ?>
                    </td>
                    <td class="text-center">
                        <?= $row['total_tickets'] ?>
                    </td>
                    <td class="text-end text-success fw-bold">
                        <?= number_format($row['total_revenue']) ?> đ
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
include "includes/layout.php";
