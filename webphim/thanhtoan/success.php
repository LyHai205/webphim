<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán thành công</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5 text-center">
    <h2 class="text-success">🎉 Thanh toán thành công!</h2>
    <p>Cảm ơn bạn đã đặt vé.</p>

    <a href="../ve/vecuatoi.php" class="btn btn-primary">
        🎟️ Xem vé của tôi
    </a>
</div>

</body>
</html>
