<?php
$title = "Quà đã đổi";
$hideSlider = true;
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/connect.php';

$user_id = (int) $_SESSION['user_id'];

$q = $conn->query("
    SELECT r.title, r.description, rr.redeem_code, rr.status, rr.created_at
    FROM reward_redemptions rr
    JOIN reward_items r ON rr.reward_id = r.id
    WHERE rr.user_id = $user_id
    ORDER BY rr.created_at DESC
");
?>



<div class="col-md-8">
    <div class="row justify-content-center">
        <div class="col-md-8 profile-wrapper">

            <h2>🎁 Quà đã đổi</h2>

            <?php if ($q->num_rows > 0): ?>
                <?php while ($row = $q->fetch_assoc()): ?>
                    <div class="profile-card">

                        <div class="reward-title">
                            <?= htmlspecialchars($row['title']) ?>
                        </div>

                        <div class="reward-desc">
                            <?= htmlspecialchars($row['description']) ?>
                        </div>

                        <div class="reward-info">
                            <span class="reward-code">
                                <?= $row['redeem_code'] ?>
                            </span>

                            <span class="reward-status <?= $row['status'] == 'unused' ? 'status-unused' : 'status-used' ?>">
                                <?= $row['status'] == 'unused' ? '🟢 Chưa dùng' : '🔴 Đã dùng' ?>
                            </span>
                        </div>

                        <div class="reward-time">
                            ⏰ <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                        </div>

                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="profile-card text-center text-muted">
                    Bạn chưa đổi quà nào 🎁
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include '../includes/layout.php';

