<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$order_id = (int)$_GET['order_id'];
$amount = (int)$_GET['amount'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thanh toán MoMo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5 text-center">
    <h3 class="mb-3">🟣 Thanh toán MoMo</h3>

    <img src="https://developers.momo.vn/v3/assets/images/qr-code.png"
         style="max-width:280px" class="mb-3">

    <p class="fw-bold">
        Số tiền: <?= number_format($amount) ?>đ
    </p>

    <form method="post" action="confirm_payment.php">
        <input type="hidden" name="order_id" value="<?= $order_id ?>">
        <input type="hidden" name="method" value="momo">

        <button class="btn btn-success btn-lg">
            ✅ Giả lập thanh toán thành công
        </button>
    </form>
</div>

</body>
</html>
