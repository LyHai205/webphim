<?php
/**
 * File nhận kết quả thanh toán từ VNPay
 * VNPay sẽ redirect khách hàng về URL này sau khi thanh toán
 */

session_start();
require_once 'vnpay_config.php';
require_once 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$title = 'Kết quả thanh toán';
$success = false;
$message = '';
$orderInfo = array();

// Kiểm tra có dữ liệu trả về không
if (isset($_GET['vnp_ResponseCode'])) {
    // Lấy toàn bộ dữ liệu từ VNPay
    $vnpData = $_GET;
    
    // Xác thực chữ ký
    $isValidSignature = vnpay_verify_signature($vnpData);
    
    if ($isValidSignature) {
        $vnp_ResponseCode = $vnpData['vnp_ResponseCode'];
        $vnp_TxnRef = $vnpData['vnp_TxnRef'];
        $vnp_Amount = $vnpData['vnp_Amount'] / 100; // Chia 100 để lấy số tiền thực
        $vnp_BankCode = isset($vnpData['vnp_BankCode']) ? $vnpData['vnp_BankCode'] : '';
        $vnp_TransactionNo = isset($vnpData['vnp_TransactionNo']) ? $vnpData['vnp_TransactionNo'] : '';
        $vnp_PayDate = isset($vnpData['vnp_PayDate']) ? $vnpData['vnp_PayDate'] : '';
        
        // Lấy order ID từ session mapping
        $orderId = null;
        if (isset($_SESSION['vnpay_order_mapping'][$vnp_TxnRef])) {
            $orderId = $_SESSION['vnpay_order_mapping'][$vnp_TxnRef];
        } elseif (isset($_SESSION['pending_payment']['order_id'])) {
            $orderId = $_SESSION['pending_payment']['order_id'];
        }
        
        if ($vnp_ResponseCode == '00') {
            // Thanh toán thành công
            $success = true;
            $message = 'Thanh toán thành công!';
            
            // Cập nhật trạng thái đơn hàng
            if ($orderId) {
                // Lưu thông tin thanh toán
                $paymentDate = date('Y-m-d H:i:s');
                if ($vnp_PayDate) {
                    $paymentDate = DateTime::createFromFormat('YmdHis', $vnp_PayDate)->format('Y-m-d H:i:s');
                }
                
                // Cập nhật đơn hàng
                $sqlUpdate = "UPDATE dondathang 
                             SET DaThanhToan = 1, 
                                 PhuongThucThanhToan = 'vnpay',
                                 MaGiaoDichVNPay = ?,
                                 NgayThanhToan = ?
                             WHERE MaDonHang = ?";
                $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
                mysqli_stmt_bind_param($stmtUpdate, 'ssi', $vnp_TransactionNo, $paymentDate, $orderId);
                
                if (mysqli_stmt_execute($stmtUpdate)) {
                    // Lấy thông tin đơn hàng
                    $sqlOrder = "SELECT dh.*, kh.HoTen, kh.Email 
                                FROM dondathang dh 
                                JOIN khachhang kh ON dh.MaKH = kh.MaKH 
                                WHERE dh.MaDonHang = ?";
                    $stmtOrder = mysqli_prepare($conn, $sqlOrder);
                    mysqli_stmt_bind_param($stmtOrder, 'i', $orderId);
                    mysqli_stmt_execute($stmtOrder);
                    $resultOrder = mysqli_stmt_get_result($stmtOrder);
                    $orderInfo = mysqli_fetch_assoc($resultOrder);
                    mysqli_stmt_close($stmtOrder);
                }
                mysqli_stmt_close($stmtUpdate);
            }
            
            // Xóa session pending payment
            unset($_SESSION['pending_payment']);
            if (isset($_SESSION['vnpay_order_mapping'][$vnp_TxnRef])) {
                unset($_SESSION['vnpay_order_mapping'][$vnp_TxnRef]);
            }
            
        } else {
            // Thanh toán thất bại
            $success = false;
            $message = vnpay_get_response_message($vnp_ResponseCode);
            
            // Lưu log lỗi thanh toán (tùy chọn)
            if ($orderId) {
                $sqlLog = "INSERT INTO payment_logs (MaDonHang, ResponseCode, Message, CreatedAt) 
                          VALUES (?, ?, ?, NOW())";
                if ($stmtLog = mysqli_prepare($conn, $sqlLog)) {
                    mysqli_stmt_bind_param($stmtLog, 'iss', $orderId, $vnp_ResponseCode, $message);
                    mysqli_stmt_execute($stmtLog);
                    mysqli_stmt_close($stmtLog);
                }
            }
        }
    } else {
        // Chữ ký không hợp lệ
        $success = false;
        $message = 'Chữ ký không hợp lệ. Giao dịch có thể bị giả mạo!';
    }
} else {
    // Không có dữ liệu trả về
    $message = 'Không nhận được thông tin thanh toán từ VNPay';
}

ob_start();
?>

<div class="container" style="margin-top: 50px;">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-<?php echo $success ? 'success' : 'danger'; ?>">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="glyphicon glyphicon-<?php echo $success ? 'ok-circle' : 'remove-circle'; ?>"></i>
                        <?php echo $success ? 'THANH TOÁN THÀNH CÔNG' : 'THANH TOÁN THẤT BẠI'; ?>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                        <h4><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></h4>
                    </div>
                    
                    <?php if ($success && !empty($orderInfo)): ?>
                        <div class="well">
                            <h4>Thông tin đơn hàng</h4>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Mã đơn hàng:</th>
                                    <td><strong>#<?php echo $orderInfo['MaDonHang']; ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Khách hàng:</th>
                                    <td><?php echo htmlspecialchars($orderInfo['HoTen'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo htmlspecialchars($orderInfo['Email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                                <tr>
                                    <th>Ngày đặt:</th>
                                    <td><?php echo date('d/m/Y H:i', strtotime($orderInfo['NgayDat'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Ngày giao dự kiến:</th>
                                    <td><?php echo date('d/m/Y', strtotime($orderInfo['NgayGiao'])); ?></td>
                                </tr>
                                <?php if (isset($vnp_Amount)): ?>
                                <tr>
                                    <th>Số tiền đã thanh toán:</th>
                                    <td><strong class="text-success"><?php echo number_format($vnp_Amount, 0, ',', '.'); ?> VNĐ</strong></td>
                                </tr>
                                <?php endif; ?>
                                <?php if (isset($vnp_TransactionNo) && $vnp_TransactionNo): ?>
                                <tr>
                                    <th>Mã giao dịch VNPay:</th>
                                    <td><?php echo htmlspecialchars($vnp_TransactionNo, ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if (isset($vnp_BankCode) && $vnp_BankCode): ?>
                                <tr>
                                    <th>Ngân hàng:</th>
                                    <td><?php echo htmlspecialchars($vnp_BankCode, ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                            
                            <div class="alert alert-info">
                                <i class="glyphicon glyphicon-info-sign"></i>
                                <strong>Lưu ý:</strong> Đơn hàng của bạn đã được xác nhận và đang được xử lý. 
                                Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!$success): ?>
                        <div class="well">
                            <h4>Chi tiết lỗi</h4>
                            <?php if (isset($vnp_ResponseCode)): ?>
                                <p><strong>Mã lỗi:</strong> <?php echo htmlspecialchars($vnp_ResponseCode, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                            <?php if (isset($vnp_TxnRef)): ?>
                                <p><strong>Mã tham chiếu:</strong> <?php echo htmlspecialchars($vnp_TxnRef, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                            
                            <div class="alert alert-warning">
                                <i class="glyphicon glyphicon-exclamation-sign"></i>
                                Nếu số tiền đã bị trừ, vui lòng liên hệ với chúng tôi để được hỗ trợ.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="text-center" style="margin-top: 20px;">
                        <?php if ($success): ?>
                            <a href="index.php" class="btn btn-primary btn-lg">
                                <i class="glyphicon glyphicon-home"></i> Về trang chủ
                            </a>
                        <?php else: ?>
                            <a href="giohang.php" class="btn btn-warning btn-lg">
                                <i class="glyphicon glyphicon-shopping-cart"></i> Quay lại giỏ hàng
                            </a>
                            <a href="index.php" class="btn btn-default btn-lg">
                                <i class="glyphicon glyphicon-home"></i> Về trang chủ
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
