<?php
$title = "Lịch sử tích điểm";
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'connect.php';

$user_id = $_SESSION['user_id'];

/* =====================
   TỔNG ĐIỂM
===================== */
$sql = "SELECT total_points FROM user_points WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$total = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$totalPoints = $total['total_points'] ?? 0;

/* =====================
   LỊCH SỬ ĐIỂM
===================== */
$sql = "
    SELECT points, reason, order_id, created_at
    FROM point_history
    WHERE user_id = ?
    ORDER BY created_at DESC
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$logs = mysqli_stmt_get_result($stmt);
?>



<div class="col-md-8">
    <div class="row justify-content-center">

        <div class="col-md-10 point-wrapper">

            <h2>⭐ Lịch sử tích điểm</h2>

            <!-- TỔNG ĐIỂM -->
            <div class="total-point">
                <h3><?= number_format($totalPoints) ?> điểm</h3>
                <small>Tổng điểm hiện tại</small>
            </div>

            <!-- BẢNG -->
            <div class="table-responsive table-point">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Nội dung</th>
                            <th>Điểm</th>
                            <th>Đơn hàng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($logs) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($logs)): ?>
                                <tr>
                                    <td>
                                        <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['reason'] ?? '-') ?>
                                    </td>

                                    <td class="<?= $row['points'] >= 0 ? 'point-plus' : 'point-minus' ?>">
                                        <?= $row['points'] >= 0 ? '+' : '' ?>
                                        <?= number_format($row['points']) ?>
                                    </td>

                                    <td>
                                        <?= $row['order_id'] ? '#'.$row['order_id'] : '-' ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Chưa có lịch sử tích điểm
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
include 'includes/layout.php';

