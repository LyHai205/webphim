
<?php
session_start();
include "../includes/connect.php";
$VIETQR_BANK_ID   = "VCB"; 
$VIETQR_ACCOUNT  = "0123456789"; 
$VIETQR_NAME     = "NGUYEN VAN A"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$order_id = intval($_POST['order_id'] ?? 0);
$method   = $_POST['payment_method'] ?? '';

if ($order_id <= 0 || !in_array($method, ['vietqr', 'momo'])) {
    die("Dữ liệu thanh toán không hợp lệ");
}

/* KIỂM TRA ĐƠN */
$order = $conn->query("
    SELECT * FROM orders
    WHERE id = $order_id AND user_id = {$_SESSION['user_id']} AND status = 'pending'
")->fetch_assoc();

if (!$order) {
    die("Đơn hàng không tồn tại hoặc đã thanh toán");
}

/* =========================
   GIẢ LẬP THANH TOÁN
========================= */

if ($method === 'vietqr') {

    $amount = (int)$order['total_price'];
    $orderCode = "WEBPHIM_" . $order_id;

    $qrUrl = "https://img.vietqr.io/image/"
           . $VIETQR_BANK_ID . "-"
           . $VIETQR_ACCOUNT
           . "-compact2.png"
           . "?amount=" . $amount
           . "&addInfo=" . urlencode($orderCode)
           . "&accountName=" . urlencode($VIETQR_NAME);

    // Chuyển sang trang hiển thị QR
    header("Location: vietqr.php?order_id=$order_id&qr=" . urlencode($qrUrl));
    exit;
}


if ($method === 'momo') {

    $amount = (int)$order['total_price'];

    header("Location: thanhtoan/momo.php?order_id=$order_id&amount=$amount");
    exit;
}


/* =========================
   THANH TOÁN THÀNH CÔNG
========================= */

$conn->query("
    UPDATE orders
    SET status = 'paid'
    WHERE id = $order_id
");

header("Location: success.php?order_id=$order_id");
exit;
