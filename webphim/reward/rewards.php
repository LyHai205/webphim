<?php
$title = "Đổi điểm";
$hideSlider = true;
ob_start();

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../connect.php';
$user_id = $_SESSION['user_id'];

/* ===== Tổng điểm ===== */
$stmt = $conn->prepare("SELECT total_points FROM user_points WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalPoints = $stmt->get_result()->fetch_assoc()['total_points'] ?? 0;

/* ===== Danh sách quà ===== */
$rewards = mysqli_query($conn, "
    SELECT * FROM reward_items
    WHERE is_active = 1
    ORDER BY point_cost ASC
");
?>

</style>
<div class="col-md-8">
    <div class="point-wrapper">

        <h2>🎁 Đổi điểm lấy quà</h2>

        <div class="total-point mb-4">
            <h3><?= number_format($totalPoints) ?> điểm</h3>
            <small>Điểm hiện có</small>
        </div>

        <div class="row">
            <?php while ($r = mysqli_fetch_assoc($rewards)): ?>
                <div class="col-md-4 mb-4">
                    <div class="profile-card h-100 text-center">
                        <h5 class="text-info"><?= $r['title'] ?></h5>
                        <p class="text-white small"><?= $r['description'] ?></p>

                        <div class="badge badge-warning mb-3">
                            <?= number_format($r['point_cost']) ?> điểm
                        </div>

                        <?php if ($totalPoints >= $r['point_cost']): ?>
                            <form method="POST" action="redeem_reward.php">
                                <input type="hidden" name="reward_id" value="<?= $r['id'] ?>">
                                <button class="btn btn-primary btn-sm">
                                    🔄 Đổi ngay
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled>
                                ❌ Không đủ điểm
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
include '../includes/layout.php';

