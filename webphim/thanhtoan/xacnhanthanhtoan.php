<?php
session_start();
include "../includes/connect.php";

$user_id  = $_SESSION['user_id'];
$order_id = (int)$_POST['order_id'];

$conn->begin_transaction();

try {

    /* 1️⃣ Lấy thông tin order */
    $order = $conn->query("
        SELECT * FROM orders 
        WHERE id = $order_id AND user_id = $user_id AND status = 'pending'
    ")->fetch_assoc();

    if (!$order) {
        throw new Exception("Đơn hàng không hợp lệ");
    }

    /* 2️⃣ Update orders */
    $conn->query("
        UPDATE orders 
        SET status = 'paid'
        WHERE id = $order_id
    ");

    /* 3️⃣ Insert tickets (VÉ ĐÃ BÁN) */
    $seats = $conn->query("
        SELECT os.seat_id, os.price
        FROM order_seats os
        WHERE os.order_id = $order_id
    ");

    while ($s = $seats->fetch_assoc()) {
        $conn->query("
            INSERT INTO tickets (user_id, showtime_id, seat_id, price)
            VALUES (
                $user_id,
                {$order['showtime_id']},
                {$s['seat_id']},
                {$s['price']}
            )
        ");

        /* 4️⃣ Update trạng thái ghế */
        $conn->query("
            UPDATE showtime_seats
            SET status = 'sold'
            WHERE showtime_id = {$order['showtime_id']}
            AND seat_id = {$s['seat_id']}
        ");
    }

    /* 5️⃣ Insert payments (DOANH THU) */
    $conn->query("
        INSERT INTO payments (ticket_id, amount, payment_method)
        SELECT t.id, t.price, 'momo'
        FROM tickets t
        WHERE t.showtime_id = {$order['showtime_id']}
        AND t.user_id = $user_id
        ORDER BY t.id DESC
        LIMIT {$order['total_tickets']}
    ");

    $conn->commit();

    header("Location: thanhtoan/success.php?order_id=$order_id");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Thanh toán thất bại: " . $e->getMessage());
}
