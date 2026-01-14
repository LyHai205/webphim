<?php
/**
 * File xử lý thanh toán VNPay
 * File này nhận dữ liệu đơn hàng và chuyển hướng khách hàng đến cổng thanh toán VNPay
 */

session_start();
require_once 'vnpay_config.php';
require_once 'tangvanhai.Includes/tangvanhai_connectdb.inc';

// Kiểm tra có đơn hàng trong request không
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    $_SESSION['payment_error'] = 'Không tìm thấy thông tin đơn hàng';
    header('Location: giohang.php');
    exit();
}

$orderId = intval($_GET['order_id']);

// Lấy thông tin đơn hàng từ database
$sql = "SELECT dh.*, kh.HoTen, kh.Email 
        FROM dondathang dh 
        JOIN khachhang kh ON dh.MaKH = kh.MaKH 
        WHERE dh.MaDonHang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    $_SESSION['payment_error'] = 'Đơn hàng không tồn tại';
    header('Location: giohang.php');
    exit();
}

$order = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Kiểm tra đơn hàng đã thanh toán chưa
if ($order['DaThanhToan'] == 1) {
    $_SESSION['payment_error'] = 'Đơn hàng đã được thanh toán';
    header('Location: index.php');
    exit();
}

// Tính tổng tiền đơn hàng
$sqlTotal = "SELECT SUM(SoLuong * DonGia) as TongTien 
             FROM chitietdathang 
             WHERE MaDonHang = ?";
$stmtTotal = mysqli_prepare($conn, $sqlTotal);
mysqli_stmt_bind_param($stmtTotal, 'i', $orderId);
mysqli_stmt_execute($stmtTotal);
$resultTotal = mysqli_stmt_get_result($stmtTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$tongTien = $rowTotal['TongTien'];
mysqli_stmt_close($stmtTotal);

if ($tongTien <= 0) {
    $_SESSION['payment_error'] = 'Số tiền đơn hàng không hợp lệ';
    header('Location: giohang.php');
    exit();
}

// Tạo thông tin đơn hàng
$orderInfo = "Thanh toan don hang #" . $orderId . " - " . $order['HoTen'];

// Tạo URL thanh toán VNPay
$paymentUrl = vnpay_create_payment_url($tongTien, $orderInfo, $orderId);

// Lưu thông tin vào session để xác thực sau
$_SESSION['pending_payment'] = array(
    'order_id' => $orderId,
    'amount' => $tongTien,
    'time' => time()
);

// Chuyển hướng đến VNPay
header('Location: ' . $paymentUrl);
exit();
?>
