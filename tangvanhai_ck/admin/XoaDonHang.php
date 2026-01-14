<?php
session_start();
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$order_id = intval($_GET['id'] ?? 0);

if ($order_id <= 0) {
    header('Location: QuanLyDonHang.php');
    exit();
}

// Kiem tra don hang ton tai
$sql = "SELECT MaDonHang FROM dondathang WHERE MaDonHang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);
    header('Location: QuanLyDonHang.php');
    exit();
}
mysqli_stmt_close($stmt);

// Xoa chi tiet don hang truoc
$sql_detail = "DELETE FROM chitietdathang WHERE MaDonHang = ?";
$stmt_detail = mysqli_prepare($conn, $sql_detail);
mysqli_stmt_bind_param($stmt_detail, 'i', $order_id);
mysqli_stmt_execute($stmt_detail);
mysqli_stmt_close($stmt_detail);

// Xoa don hang
$sql_delete = "DELETE FROM dondathang WHERE MaDonHang = ?";
$stmt_delete = mysqli_prepare($conn, $sql_delete);
mysqli_stmt_bind_param($stmt_delete, 'i', $order_id);
$success = mysqli_stmt_execute($stmt_delete);
mysqli_stmt_close($stmt_delete);

if ($success) {
    header('Location: QuanLyDonHang.php?msg=deleted');
} else {
    header('Location: QuanLyDonHang.php?msg=error');
}
exit();
?>
