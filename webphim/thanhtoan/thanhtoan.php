<?php
session_start();
include "../includes/connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id  = (int)$_SESSION['user_id'];
$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Đơn hàng không hợp lệ");
}

$sql = "
    SELECT 
        o.id,
        o.total_price,
        o.total_tickets,
        o.status,
        o.created_at,
        m.title AS movie_title,
        s.show_time
    FROM orders o
    JOIN movies m ON o.movie_id = m.id
    JOIN showtimes s ON o.showtime_id = s.id
    WHERE o.id = $order_id AND o.user_id = $user_id
";
$order = $conn->query($sql)->fetch_assoc();

if (!$order) die("Không tìm thấy đơn hàng");

$seatResult = $conn->query("
    SELECT seat_id 
    FROM order_seats 
    WHERE order_id = $order_id
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="payment-card p-4">

                <!-- HEADER -->
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-white">💳 Thanh Toán</h1>
                    <p class="text-secondary">Xác nhận đơn vé rạp chiếu phim</p>
                </div>

                <!-- INFO -->
                <div>
                    <p class="movie-title mb-2">🎬 <?= htmlspecialchars($order['movie_title']) ?></p>

                    <p class="mb-1">
                        🕒 Suất chiếu:
                        <span class="fw-semibold text-white">
                            <?= date("d/m/Y H:i", strtotime($order['show_time'])) ?>
                        </span>
                    </p>

                    <p class="mb-1">
                        💺 Ghế:
                        <span class="fw-semibold text-white">
                            <?php
                            while ($s = $seatResult->fetch_assoc()) {
                                echo htmlspecialchars($s['seat_id']) . " ";
                            }
                            ?>
                        </span>
                    </p>

                    <p class="mb-1">
                        🎟️ Số vé:
                        <span class="fw-semibold text-white">
                            <?= $order['total_tickets'] ?>
                        </span>
                    </p>

                    <div class="divider"></div>

                    <p class="total-price text-center">
                        <?= number_format($order['total_price']) ?> đ
                    </p>
                </div>

                <!-- PAYMENT -->
                <?php if ($order['status'] === 'pending'): ?>
                <form method="post" action="process_payment.php" class="mt-4">

                    <input type="hidden" name="order_id" value="<?= $order_id ?>">

                    <h5 class="mb-3 fw-bold text-white">🔐 Phương thức thanh toán</h5>

                    <label class="payment-option d-flex align-items-center mb-3">
                        <input class="form-check-input me-3" type="radio" name="payment_method" value="vietqr" required>
                        <span>📱 VietQR – Quét mã ngân hàng</span>
                    </label>

                    <label class="payment-option d-flex align-items-center mb-4">
                        <input class="form-check-input me-3" type="radio" name="payment_method" value="momo">
                        <span>🟣 Ví MoMo</span>
                    </label>

                    <button class="btn btn-primary btn-lg w-100 fw-bold">
                         Xác Nhận Thanh Toán
                    </button>
                </form>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>

