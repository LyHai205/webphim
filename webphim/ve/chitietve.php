<?php
session_start();
include '../includes/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    die("Thiếu mã đơn hàng");
}

$user_id  = (int)$_SESSION['user_id'];
$order_id = (int)$_GET['order_id'];

// DEBUG – BẠN CÓ THỂ IN RA ĐỂ TEST
// echo "User: $user_id - Order: $order_id"; exit;

$sql = "
    SELECT 
        o.id AS order_id,
        o.total_price,
        o.total_tickets,
        o.created_at,
        m.title AS movie_title,
        s.show_time,
        r.room_name,
        r.room_type,
        GROUP_CONCAT(se.seat_number ORDER BY se.seat_number SEPARATOR ', ') AS seats
    FROM orders o
    JOIN movies m ON o.movie_id = m.id
    JOIN showtimes s ON o.showtime_id = s.id
    JOIN rooms r ON s.room_id = r.id
    JOIN order_seats os ON o.id = os.order_id
    JOIN seats se ON os.seat_id = se.id
    WHERE o.id = ?
      AND o.user_id = ?
      AND o.status = 'paid'
    GROUP BY o.id
    LIMIT 1
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Không tìm thấy vé hoặc vé chưa thanh toán");
}

$ticket = $result->fetch_assoc();
// =====================
// TẠO QR CODE VÉ
// =====================
$qrData = "WEBPHIM|ORDER:{$ticket['order_id']}|USER:{$user_id}|TIME:{$ticket['show_time']}";
$qrUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=" . urlencode($qrData);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết vé</title>
<link rel="stylesheet" href="/webphim/css/ve.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- VE styles moved to /webphim/css/ve.css -->
<script>
document.documentElement.classList.add('ve-page');
</script>
<body>

<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h4 class="mb-0">🎟️ VÉ XEM PHIM</h4>
        </div>

        <div class="card-body fs-5">

            <p><strong>🎬 Phim:</strong>
        <span><?= htmlspecialchars($ticket['movie_title']) ?></span>
    </p>

    <p><strong>🕒 Suất chiếu:</strong>
        <span><?= date("d/m/Y H:i", strtotime($ticket['show_time'])) ?></span>
    </p>

    <p><strong>🏢 Phòng chiếu:</strong>
        <span>
            <?= htmlspecialchars($ticket['room_name']) ?>
            (<?= htmlspecialchars($ticket['room_type']) ?>)
        </span>
    </p>

    <p><strong>💺 Ghế:</strong>
        <span class="seat-highlight">
            <?= htmlspecialchars($ticket['seats']) ?>
        </span>
    </p>

    <p><strong>🎟️ Số vé:</strong>
        <span><?= $ticket['total_tickets'] ?></span>
    </p>

    <p class="price-highlight">
        💰 Tổng tiền: <?= number_format($ticket['total_price']) ?>đ
    </p>

    <p class="status-paid">
        ✅ Trạng thái: Đã thanh toán
    </p>
<hr>

<div class="row align-items-center mt-4">
    <div class="col-md-7">
        <ul class="list-unstyled fs-6">
            <li> <strong>Mã đơn:</strong> #<?= $ticket['order_id'] ?></li>
            <li> <strong>Khách hàng:</strong> ID <?= $user_id ?></li>
            <li> <strong>Thời gian mua:</strong>
                <?= date("d/m/Y H:i", strtotime($ticket['created_at'])) ?>
            </li>
        </ul>

        <div class="alert alert-success mt-3">
          Vui lòng xuất trình <strong>QR Code</strong> này tại quầy để check-in
        </div>
    </div>

    <div class="col-md-5 text-center qr-box">
        <img src="<?= $qrUrl ?>" alt="QR Vé" class="img-fluid border rounded p-2">
    </div>
</div>

            <hr>

            <div class="text-center">
                <a href="vecuatoi.php" class="btn btn-primary px-4">
                     Quay lại vé của tôi
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
