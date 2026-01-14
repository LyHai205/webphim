<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=UTF-8");
include "../includes/connect.php";

/* =======================
   CHƯA ĐĂNG NHẬP
======================= */
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "need_login" => true,
        "message" => "Vui lòng đăng nhập để đặt vé"
    ]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

/* =======================
   ĐỌC JSON
======================= */
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Dữ liệu gửi lên không hợp lệ"
    ]);
    exit;
}

$movie_id    = (int)($data['movie_id'] ?? 0);
$showtime_id = (int)($data['showtime_id'] ?? 0);
$seats       = $data['seats'] ?? [];

/* =======================
   VALIDATE
======================= */
if ($movie_id <= 0 || $showtime_id <= 0 || !is_array($seats) || empty($seats)) {
    echo json_encode([
        "success" => false,
        "message" => "Thiếu thông tin đặt vé"
    ]);
    exit;
}

/* =======================
   LẤY GIÁ
======================= */
$priceQuery = $conn->query("SELECT price FROM showtimes WHERE id = $showtime_id");

if (!$priceQuery || $priceQuery->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Suất chiếu không tồn tại"
    ]);
    exit;
}

$price = (int)$priceQuery->fetch_assoc()['price'];
$total_price = count($seats) * $price;

/* =======================
   TRANSACTION
======================= */
$conn->begin_transaction();

try {

    // Tạo đơn hàng
    $stmt = $conn->prepare("
        INSERT INTO orders(user_id, movie_id, showtime_id, total_price, total_tickets)
        VALUES (?, ?, ?, ?, ?)
    ");

    $total_tickets = count($seats);

    // ✅ SỬA KIỂU DỮ LIỆU
    $stmt->bind_param(
        "iiiii",
        $user_id,
        $movie_id,
        $showtime_id,
        $total_price,
        $total_tickets
    );

    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Xử lý từng ghế
    foreach ($seats as $seat_id) {
        $seat_id = (int)$seat_id;

        $check = $conn->query("
            SELECT status FROM showtime_seats
            WHERE showtime_id = $showtime_id AND seat_id = $seat_id
            FOR UPDATE
        ");

        if (!$check || $check->num_rows === 0) {
            throw new Exception("Ghế không tồn tại");
        }

        $status = $check->fetch_assoc()['status'];
        if ($status !== 'available') {
            throw new Exception("Có ghế đã được đặt, vui lòng chọn lại");
        }

        $conn->query("
            INSERT INTO order_seats(order_id, seat_id, price)
            VALUES ($order_id, $seat_id, $price)
        ");

        $conn->query("
            UPDATE showtime_seats
            SET status = 'sold'
            WHERE showtime_id = $showtime_id AND seat_id = $seat_id
        ");
    }

    // Cập nhật số lượng
    $conn->query("
        UPDATE movies
        SET so_luong_da_dat = so_luong_da_dat + $total_tickets
        WHERE id = $movie_id
    ");

    $conn->commit();

    echo json_encode([
    "success" => true,
    "message" => "Chọn ghế thành công",
    "order_id" => $order_id
]);


} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
