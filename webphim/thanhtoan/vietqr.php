<?php
session_start();
include "../includes/connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);
$qr = $_GET['qr'] ?? '';

if ($order_id <= 0) {
    die("Đơn hàng không hợp lệ");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thanh toán VietQR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="qr-card text-center">

                <!-- HEADER -->
                <h1 class="display-6 fw-bold text-white mb-2">
                     Thanh Toán QR
                </h1>
                <p class="text-secondary mb-4">
                    Quét mã bằng ứng dụng ngân hàng để hoàn tất thanh toán
                </p>

                <!-- QR -->
                <div class="qr-box mb-4">
                    <img src="<?= htmlspecialchars($qr) ?>" class="img-fluid" style="max-width:280px;">
                </div>

                <!-- NOTE -->
                <div class="transfer-note mb-4">
                    NỘI DUNG CHUYỂN KHOẢN<br>
                    WEBPHIM_<?= $order_id ?>
                </div>

                <!-- CONFIRM -->
                <form method="post" action="confirm_vietqr.php" class="mb-3">
                    <input type="hidden" name="order_id" value="<?= $order_id ?>">
                    <button class="btn btn-primary btn-lg w-100 fw-bold">
                         Tôi Đã Thanh Toán
                    </button>
                </form>

                <!-- BACK -->
                <a href="../index.php" class="btn btn-outline-light w-100">
                     Về Trang Chủ
                </a>

            </div>

        </div>
    </div>
</div>

</body>
</html>

