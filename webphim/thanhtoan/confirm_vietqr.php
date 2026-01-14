<?php
session_start();
include "../includes/connect.php";
require_once "../mail/send_mail.php";

/* =====================
   KIỂM TRA ĐĂNG NHẬP
===================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id  = (int)$_SESSION['user_id'];
$order_id = (int)($_POST['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Đơn hàng không hợp lệ");
}

$conn->begin_transaction();

try {

    /* =====================
       LẤY THÔNG TIN ORDER
    ===================== */
    $stmt = $conn->prepare("
        SELECT * FROM orders
        WHERE id = ? AND user_id = ? AND status = 'pending'
        FOR UPDATE
    ");
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        throw new Exception("Đơn hàng không tồn tại hoặc đã thanh toán");
    }

    /* =====================
       UPDATE ORDER
    ===================== */
    $stmt = $conn->prepare("
        UPDATE orders
        SET status = 'paid'
        WHERE id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    /* =====================
       LẤY GHẾ TRONG ĐƠN
    ===================== */
    $seats = $conn->prepare("
        SELECT os.seat_id, os.price
        FROM order_seats os
        WHERE os.order_id = ?
    ");
    $seats->bind_param("i", $order_id);
    $seats->execute();
    $seatResult = $seats->get_result();

    $ticketIds = [];

    /* =====================
       INSERT TICKETS + UPDATE SEATS
    ===================== */
    while ($row = $seatResult->fetch_assoc()) {

        // Insert ticket
        $stmt = $conn->prepare("
            INSERT INTO tickets (user_id, showtime_id, seat_id, price)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iiid",
            $user_id,
            $order['showtime_id'],
            $row['seat_id'],
            $row['price']
        );
        $stmt->execute();

        $ticketIds[] = $stmt->insert_id;

        // Update ghế
        $stmt = $conn->prepare("
            UPDATE showtime_seats
            SET status = 'sold'
            WHERE showtime_id = ?
              AND seat_id = ?
        ");
        $stmt->bind_param("ii", $order['showtime_id'], $row['seat_id']);
        $stmt->execute();
    }

    /* =====================
       INSERT PAYMENTS
    ===================== */
    $stmt = $conn->prepare("
        INSERT INTO payments (
            order_id, amount, payment_method, status, created_at
        )
        VALUES (?, ?, 'vietqr', 'success', NOW())
    ");
    $stmt->bind_param("id", $order_id, $order['total_price']);
    $stmt->execute();

    /* =====================
       ⭐ TÍCH ĐIỂM KHÁCH HÀNG (MỚI)
    ===================== */
    $points = $order['total_tickets'] * 10;

    // Tổng điểm
    $stmt = $conn->prepare("
        INSERT INTO user_points (user_id, total_points)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE total_points = total_points + VALUES(total_points)
    ");
    $stmt->bind_param("ii", $user_id, $points);
    $stmt->execute();

    // Lịch sử điểm
    $stmt = $conn->prepare("
        INSERT INTO point_history (user_id, order_id, movie_id, points, reason)
        VALUES (?, ?, ?, ?, 'Mua vé xem phim')
    ");
    $stmt->bind_param(
        "iiii",
        $user_id,
        $order_id,
        $order['movie_id'],
        $points
    );
    $stmt->execute();

    /* =====================
       LẤY THÔNG TIN GỬI MAIL
    ===================== */
    $stmt = $conn->prepare("
        SELECT 
            o.id AS order_id,
            o.total_price,
            o.total_tickets,
            m.title AS movie_title,
            s.show_time,
            GROUP_CONCAT(se.seat_number ORDER BY se.seat_number SEPARATOR ', ') AS seats,
            u.email,
            u.names
        FROM orders o
        JOIN movies m ON o.movie_id = m.id
        JOIN showtimes s ON o.showtime_id = s.id
        JOIN order_seats os ON o.id = os.order_id
        JOIN seats se ON os.seat_id = se.id
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ?
        GROUP BY o.id
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $ticketInfo = $stmt->get_result()->fetch_assoc();

    /* =====================
       GỬI MAIL
    ===================== */
    sendTicketMail(
        $ticketInfo['email'],
        $ticketInfo['names'],
        $ticketInfo
    );

    $conn->commit();
    header("Location: ../ve/vecuatoi.php?success=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Thanh toán thất bại: " . $e->getMessage());
}
