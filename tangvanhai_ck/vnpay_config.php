<?php
/**
 * Cấu hình VNPay Payment Gateway
 * Đây là file cấu hình demo cho tích hợp VNPay
 */

// Môi trường (sandbox/production)
define('VNPAY_ENVIRONMENT', 'sandbox'); // Đổi thành 'production' khi triển khai thực tế

// Thông tin cấu hình VNPay Sandbox (TEST) - Thông tin test chính thức
// Để test thực tế, bạn cần đăng ký tài khoản tại https://sandbox.vnpayment.vn/
// Sau khi đăng ký, thay TMN_CODE và HASH_SECRET bằng thông tin của bạn
define('VNPAY_TMN_CODE', 'DEMOV210'); // Mã TMN test mặc định (cần đăng ký để có mã riêng)
define('VNPAY_HASH_SECRET', 'RAOEXHYVSDDIIENYWSLDIIZTANXUXZFJ'); // Secret key test mặc định (cần đăng ký để có key riêng)
define('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'); // URL thanh toán sandbox

// URL return về website sau khi thanh toán
define('VNPAY_RETURN_URL', 'http://localhost/tangvanhai_ck/vnpay_return.php');

// Loại giao dịch
define('VNPAY_ORDER_TYPE', 'billpayment'); // Loại đơn hàng

// Múi giờ
date_default_timezone_set('Asia/Ho_Chi_Minh');

/**
 * Tạo mã đơn hàng unique
 */
function vnpay_create_order_id() {
    return date('YmdHis') . rand(1000, 9999);
}

/**
 * Tạo URL thanh toán VNPay
 * 
 * @param float $amount Số tiền thanh toán
 * @param string $orderInfo Thông tin đơn hàng
 * @param int $orderIdDb ID đơn hàng trong database (nếu có)
 * @return string URL thanh toán
 */
function vnpay_create_payment_url($amount, $orderInfo, $orderIdDb = null) {
    // Tạo mã đơn hàng
    $vnp_TxnRef = vnpay_create_order_id();
    
    // Nếu có orderIdDb, lưu vào session để mapping sau này
    if ($orderIdDb !== null) {
        if (!isset($_SESSION)) {
            session_start();
        }
        $_SESSION['vnpay_order_mapping'][$vnp_TxnRef] = $orderIdDb;
    }
    
    $vnp_Amount = $amount * 100; // VNPay yêu cầu số tiền * 100
    $vnp_Locale = 'vn'; // Ngôn ngữ
    $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
    
    $inputData = array(
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => VNPAY_TMN_CODE,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $orderInfo,
        "vnp_OrderType" => VNPAY_ORDER_TYPE,
        "vnp_ReturnUrl" => VNPAY_RETURN_URL,
        "vnp_TxnRef" => $vnp_TxnRef,
    );
    
    // Sắp xếp dữ liệu theo key
    ksort($inputData);
    $query = "";
    $i = 0;
    $hashdata = "";
    
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $query .= urlencode($key) . "=" . urlencode($value) . '&';
    }
    
    $vnp_Url = VNPAY_URL . "?" . $query;
    
    if (defined('VNPAY_HASH_SECRET')) {
        $vnpSecureHash = hash_hmac('sha512', $hashdata, VNPAY_HASH_SECRET);
        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
    }
    
    return $vnp_Url;
}

/**
 * Xác thực chữ ký từ VNPay
 * 
 * @param array $inputData Dữ liệu trả về từ VNPay
 * @return bool
 */
function vnpay_verify_signature($inputData) {
    $vnp_SecureHash = $inputData['vnp_SecureHash'];
    unset($inputData['vnp_SecureHash']);
    unset($inputData['vnp_SecureHashType']);
    
    ksort($inputData);
    $i = 0;
    $hashData = "";
    
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashData .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
    }
    
    $secureHash = hash_hmac('sha512', $hashData, VNPAY_HASH_SECRET);
    
    return ($secureHash === $vnp_SecureHash);
}

/**
 * Lấy thông điệp lỗi từ mã response VNPay
 * 
 * @param string $responseCode Mã response
 * @return string Thông điệp
 */
function vnpay_get_response_message($responseCode) {
    $messages = array(
        '00' => 'Giao dịch thành công',
        '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
        '09' => 'Giao dịch không thành công do: Thẻ/Tài khoản của khách hàng chưa đăng ký dịch vụ InternetBanking tại ngân hàng.',
        '10' => 'Giao dịch không thành công do: Khách hàng xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
        '11' => 'Giao dịch không thành công do: Đã hết hạn chờ thanh toán. Xin quý khách vui lòng thực hiện lại giao dịch.',
        '12' => 'Giao dịch không thành công do: Thẻ/Tài khoản của khách hàng bị khóa.',
        '13' => 'Giao dịch không thành công do Quý khách nhập sai mật khẩu xác thực giao dịch (OTP).',
        '24' => 'Giao dịch không thành công do: Khách hàng hủy giao dịch',
        '51' => 'Giao dịch không thành công do: Tài khoản của quý khách không đủ số dư để thực hiện giao dịch.',
        '65' => 'Giao dịch không thành công do: Tài khoản của Quý khách đã vượt quá hạn mức giao dịch trong ngày.',
        '75' => 'Ngân hàng thanh toán đang bảo trì.',
        '79' => 'Giao dịch không thành công do: KH nhập sai mật khẩu thanh toán quá số lần quy định.',
        '99' => 'Các lỗi khác',
    );
    
    return isset($messages[$responseCode]) ? $messages[$responseCode] : 'Lỗi không xác định';
}
?>
