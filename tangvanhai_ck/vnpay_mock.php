<?php
/**
 * Mock VNPay Payment - Giả lập thanh toán cho Development
 * Dùng file này để test chức năng khi chưa có tài khoản VNPay Sandbox
 */

session_start();
require_once 'tangvanhai.Includes/tangvanhai_connectdb.inc';

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    $_SESSION['payment_error'] = 'Không tìm thấy thông tin đơn hàng';
    header('Location: giohang.php');
    exit();
}

$orderId = intval($_GET['order_id']);

// Lấy thông tin đơn hàng
$sql = "SELECT dh.*, kh.HoTen 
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

// Tính tổng tiền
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

// Tạo trang giả lập thanh toán VNPay
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán VNPay - DEMO MODE</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 50px 0;
        }
        .payment-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
        }
        .vnpay-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .vnpay-logo img {
            height: 50px;
        }
        .demo-badge {
            background: #ff6b6b;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .order-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .amount {
            font-size: 32px;
            color: #e74c3c;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .btn-pay {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .btn-cancel {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-card">
            <div class="vnpay-logo">
                <img src="https://vnpay.vn/s1/statics.vnpay.vn/2023/6/0oxhzjmxbksr1686814746087.png" alt="VNPay">
            </div>
            
            <div class="order-info">
                <h4>Thông tin đơn hàng</h4>
                <table class="table table-borderless" style="margin-bottom: 0;">
                    <tr>
                        <td><strong>Mã đơn hàng:</strong></td>
                        <td>#<?php echo $orderId; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Khách hàng:</strong></td>
                        <td><?php echo htmlspecialchars($order['HoTen'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nội dung:</strong></td>
                        <td>Thanh toán đơn hàng sách online</td>
                    </tr>
                </table>
            </div>
            
            <div class="amount">
                <?php echo number_format($tongTien, 0, ',', '.'); ?> VNĐ
            </div>
            
            <form method="post" action="vnpay_mock_process.php">
                <input type="hidden" name="order_id" value="<?php echo $orderId; ?>">
                <input type="hidden" name="amount" value="<?php echo $tongTien; ?>">
                
                <div class="form-group">
                    <label>Chọn kết quả giả lập:</label>
                    <div class="radio">
                        <label>
                            <input type="radio" name="result" value="success" checked>
                            <strong class="text-success">Thanh toán thành công</strong>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="result" value="cancel">
                            <strong class="text-warning">Khách hàng hủy giao dịch</strong>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="result" value="failed">
                            <strong class="text-danger">Thanh toán thất bại</strong>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success btn-pay">
                    <i class="glyphicon glyphicon-ok"></i> Xác nhận thanh toán (DEMO)
                </button>
                
                <a href="giohang.php" class="btn btn-default btn-cancel">
                    <i class="glyphicon glyphicon-remove"></i> Hủy và quay lại
                </a>
            </form>
        </div>
    </div>
</body>
</html>
