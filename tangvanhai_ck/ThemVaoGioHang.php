<?php
session_start();

// Lấy thông tin từ URL
$MaSach = isset($_GET['id']) ? intval($_GET['id']) : 0;
$returnUrl = isset($_GET['url']) ? $_GET['url'] : 'index.php';

if ($MaSach <= 0) {
    header('Location: index.php');
    exit();
}

// Kết nối database để lấy thông tin sách
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$sql = "SELECT MaSach, TenSach, GiaBan, AnhBia FROM sach WHERE MaSach = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $MaSach);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$sach = mysqli_fetch_assoc($result);

if (!$sach) {
    header('Location: index.php');
    exit();
}

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['giohang'])) {
    $_SESSION['giohang'] = array();
}

// Thêm hoặc cập nhật số lượng
if (isset($_SESSION['giohang'][$MaSach])) {
    $_SESSION['giohang'][$MaSach]['soluong'] += 1;
} else {
    $_SESSION['giohang'][$MaSach] = array(
        'tensach' => $sach['TenSach'],
        'gia' => $sach['GiaBan'],
        'anhbia' => $sach['AnhBia'],
        'soluong' => 1
    );
}

// Redirect về trang trước đó
header('Location: ' . $returnUrl);
exit();
?>
