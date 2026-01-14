<?php
header('Content-Type: application/json');
include "../includes/connect.php";
$showtime_id = intval($_GET['showtime_id'] ?? 0);

if ($showtime_id === 0) {
    echo json_encode([]);
    exit;
}

$sql = "
SELECT 
    seats.id,
    seats.seat_number,
    showtime_seats.status
FROM showtime_seats
JOIN seats ON seats.id = showtime_seats.seat_id
WHERE showtime_seats.showtime_id = ?
ORDER BY seats.seat_number
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $showtime_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
