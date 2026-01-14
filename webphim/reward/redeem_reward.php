<?php
session_start();
include '../includes/connect.php';

if (!isset($_SESSION['user_id'])) die("Chưa đăng nhập");

$user_id   = $_SESSION['user_id'];
$reward_id = (int)($_POST['reward_id'] ?? 0);

$conn->begin_transaction();

try {

    /* ===== Lấy quà ===== */
    $stmt = $conn->prepare("
        SELECT * FROM reward_items 
        WHERE id = ? AND is_active = 1
    ");
    $stmt->bind_param("i", $reward_id);
    $stmt->execute();
    $reward = $stmt->get_result()->fetch_assoc();

    if (!$reward) throw new Exception("Quà không tồn tại");

    /* ===== Lấy điểm user ===== */
    $stmt = $conn->prepare("
        SELECT total_points FROM user_points 
        WHERE user_id = ? FOR UPDATE
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $userPoint = $stmt->get_result()->fetch_assoc();

    if (!$userPoint || $userPoint['total_points'] < $reward['point_cost']) {
        throw new Exception("Không đủ điểm");
    }

    /* ===== Trừ điểm ===== */
    $stmt = $conn->prepare("
        UPDATE user_points
        SET total_points = total_points - ?
        WHERE user_id = ?
    ");
    $stmt->bind_param("ii", $reward['point_cost'], $user_id);
    $stmt->execute();

    /* ===== Lịch sử điểm ===== */
    $stmt = $conn->prepare("
        INSERT INTO point_history (user_id, points, reason)
        VALUES (?, ?, ?)
    ");
    $minus = -$reward['point_cost'];
    $reason = "Đổi quà: " . $reward['title'];
    $stmt->bind_param("iis", $user_id, $minus, $reason);
    $stmt->execute();

    /* ===== Tạo mã đổi ===== */
    $code = 'BETU-' . strtoupper(substr(md5(uniqid()), 0, 8));

    $stmt = $conn->prepare("
        INSERT INTO reward_redemptions 
        (user_id, reward_id, points_used, redeem_code)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "iiis",
        $user_id,
        $reward_id,
        $reward['point_cost'],
        $code
    );
    $stmt->execute();

    $conn->commit();

    header("Location: my_rewards.php?success=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die($e->getMessage());
}
