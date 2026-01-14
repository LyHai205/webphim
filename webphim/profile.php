<?php
$title = "Thông tin cá nhân";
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
   THÔNG TIN USER
===================== */
$sql = "SELECT names, email, phone, role_id, created_at 
        FROM users 
        WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

/* =====================
   LẤY ĐIỂM
===================== */
$pointSql = "
    SELECT total_points 
    FROM user_points 
    WHERE user_id = ?
";
$stmt = mysqli_prepare($conn, $pointSql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$pointResult = mysqli_stmt_get_result($stmt);
$pointRow = mysqli_fetch_assoc($pointResult);

$totalPoints = $pointRow['total_points'] ?? 0;

/* =====================
   XÁC ĐỊNH CẤP BẬC
===================== */
if ($totalPoints >= 600) {
    $rank = "🟡 Diamond";
} elseif ($totalPoints >= 300) {
    $rank = "🟣 VIP";
} elseif ($totalPoints >= 100) {
    $rank = "🔵 Fan";
} else {
    $rank = "🟢 Newbie";
}
?>



<div class="col-md-8">
    <div class="row justify-content-center">
        <div class="col-md-8 profile-wrapper">

            <h2>👤 Thông tin cá nhân</h2>

            <!-- ĐIỂM -->
            <div class="point-box">
                <h3>⭐ <?= number_format($totalPoints) ?> điểm</h3>
                <span>Cấp bậc: <?= $rank ?></span>
            </div>

            <div class="profile-card">

                <div class="profile-item">
                    <strong>Họ tên:</strong>
                    <?= htmlspecialchars($user['names']); ?>
                </div>

                <div class="profile-item">
                    <strong>Email:</strong>
                    <?= htmlspecialchars($user['email']); ?>
                </div>

                <div class="profile-item">
                    <strong>Số điện thoại:</strong>
                    <?= htmlspecialchars($user['phone'] ?? 'Chưa cập nhật'); ?>
                </div>

                <div class="profile-item">
                    <strong>Vai trò:</strong>
                    <?= $user['role_id'] == 1 ? 'Quản trị viên' : 'Khách hàng'; ?>
                </div>

                <div class="profile-item">
                    <strong>Ngày tạo:</strong>
                    <?= date('d/m/Y H:i', strtotime($user['created_at'])); ?>
                </div>

                <div class="text-center mt-4">
                    <a href="edit_profile.php" class="btn btn-primary">
                        ✏️ Chỉnh sửa thông tin
                    </a>
                </div>
                 <div class="text-center mt-4">
                    <a href="point_history.php" class="btn btn-primary">
                        Xem lịch sử tích điểm
                    </a>
                </div>
                   <div class="text-center mt-4">
                    <a href="/webphim/reward/rewards.php" class="btn btn-primary">
                        Đổi điểm
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'includes/layout.php';

