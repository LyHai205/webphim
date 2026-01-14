<?php
/**
 * Xử lý kết quả thanh toán giả lập
 */

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$orderId = intval($_POST['order_id'] ?? 0);
$amount = floatval($_POST['amount'] ?? 0);
$result = $_POST['result'] ?? 'success';

if ($orderId <= 0) {
    header('Location: giohang.php');
    exit();
}

// Tạo dữ liệu giả lập theo format VNPay
$vnpTxnRef = date('YmdHis') . rand(1000, 9999);
$vnpTransactionNo = rand(10000000, 99999999);
$vnpPayDate = date('YmdHis');

// Map result to VNPay response code
$responseCodeMap = [
    'success' => '00',  // Giao dịch thành công
    'cancel' => '24',   // Khách hàng hủy giao dịch
    'failed' => '99',   // Lỗi khác
];

$vnpResponseCode = $responseCodeMap[$result] ?? '00';

// Tạo hash giả lập
$hashData = [
    'vnp_Amount' => $amount * 100,
    'vnp_BankCode' => 'NCB',
    'vnp_CardType' => 'ATM',
    'vnp_OrderInfo' => 'Thanh toan don hang #' . $orderId,
    'vnp_PayDate' => $vnpPayDate,
    'vnp_ResponseCode' => $vnpResponseCode,
    'vnp_TmnCode' => 'DEMOV210',
    'vnp_TransactionNo' => $vnpTransactionNo,
    'vnp_TxnRef' => $vnpTxnRef,
    'vnp_TransactionStatus' => $vnpResponseCode,
];

ksort($hashData);

// Tính secure hash
$hashSecret = 'RAOEXHYVSDDIIENYWSLDIIZTANXUXZFJ';
$hashString = '';
$i = 0;
foreach ($hashData as $key => $value) {
    if ($i == 1) {
        $hashString .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashString .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashString, $hashSecret);
$hashData['vnp_SecureHash'] = $secureHash;
$hashData['vnp_SecureHashType'] = 'SHA512';

// Lưu mapping
$_SESSION['vnpay_order_mapping'][$vnpTxnRef] = $orderId;
$_SESSION['pending_payment'] = [
    'order_id' => $orderId,
    'amount' => $amount,
    'time' => time()
];

// Redirect về return URL
$returnUrl = 'vnpay_return.php?' . http_build_query($hashData);

// Giả lập thời gian xử lý thanh toán
sleep(1);

header('Location: ' . $returnUrl);
exit();
?>
