<?php
session_start();
ob_start();
include "../includes/connect.php";


/* =====================
   KIỂM TRA ĐĂNG NHẬP
===================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

/* =====================
   LẤY DANH SÁCH VÉ
===================== */
$sql = "
    SELECT 
        o.id AS order_id,
        o.total_price,
        o.total_tickets,
        o.status,
        o.created_at,
        m.title AS movie_title,
        s.show_time
    FROM orders o
    JOIN movies m ON o.movie_id = m.id
    JOIN showtimes s ON o.showtime_id = s.id
    WHERE o.user_id = $user_id
    ORDER BY o.created_at DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Vé của tôi</title>
<link rel="stylesheet" href="/webphim/css/ve.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Styles moved to /webphim/css/ve.css -->
<script>
// mark body for ve styles
document.documentElement.classList.add('ve-page');
</script>




<div class="container my-5">
    <h2 class="mb-4">🎟️ Vé của tôi</h2>

    <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-info">
            Bạn chưa đặt vé nào.
        </div>
    <?php else: ?>

        <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Phim</th>
                    <th>Suất chiếu</th>
                    <th>Số vé</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['movie_title']) ?></td>
                    <td><?= date("d/m/Y H:i", strtotime($row['show_time'])) ?></td>
                    <td class="text-center"><?= $row['total_tickets'] ?></td>
                    <td class="text-danger fw-bold">
                        <?= number_format($row['total_price']) ?>đ
                    </td>
                    <td class="text-center">
                        <?php if ($row['status'] === 'paid'): ?>
                            <span class="badge bg-primary">Đã thanh toán</span>
                        <?php else: ?>
                            <span class="badge bg-danger text-dark">Chưa thanh toán</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($row['status'] === 'paid'): ?>
                            <a href="chitietve.php?order_id=<?= $row['order_id'] ?>"
                               class="btn btn-sm btn-primary">
                                Xem vé
                            </a>
                        <?php else: ?>
                            <a href="../thanhtoan/thanhtoan.php?order_id=<?= $row['order_id'] ?>"
                               class="btn btn-sm btn-success">
                                Thanh toán
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
<?php if (isset($_GET['success'])): ?>

<?php endif; ?>

    <?php endif; ?>
</div>

</body>
</html>
 