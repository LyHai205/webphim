<?php
include "../includes/connect.php";

$movie_id    = $_GET['movie_id'] ?? 0;
$showtime_id = $_GET['showtime_id'] ?? 0;

if ($showtime_id == 0) {
    die("Thiếu suất chiếu!");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chọn ghế ngồi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>

<div class="container my-5">

    <div class="text-center mb-4">
        <h1 class="display-4 fw-bold text-white text-center soft-glow">
    🎬 CHỌN GHẾ NGỒI
</h1>

    </div>

    <div class="screen">SCREEN</div>

    <div class="card bg-dark border-0 shadow-lg mb-4">
        <div class="card-body">
            <div id="seatContainer"></div>
        </div>
    </div>

    <div class="seat-legend">
        <div><span class="legend-box available"></span> Ghế trống</div>
        <div><span class="legend-box selected"></span> Đang chọn</div>
        <div><span class="legend-box sold"></span> Đã bán</div>
    </div>

    <div class="text-center">
        <button id="btnBook" class="btn btn-light btn-lg px-5 fw-bold">
            🎟️ Đặt vé ngay
        </button>
    </div>

</div>

<script>
let selectedSeats = [];

fetch("get_seats.php?showtime_id=<?= $showtime_id ?>")
.then(res => res.json())
.then(seats => {

    let rows = {};
    seats.forEach(seat => {
        let row = seat.seat_number.charAt(0);
        if (!rows[row]) rows[row] = [];
        rows[row].push(seat);
    });

    let html = "";
    Object.keys(rows).sort().forEach(row => {
        html += `<div class="seat-row">
                    <span class="row-label">${row}</span>`;
        rows[row].forEach(seat => {
            let cls = "seat";
            if (seat.status === "sold") cls += " unavailable";
            html += `<div class="${cls}" data-id="${seat.id}">${seat.seat_number}</div>`;
        });
        html += `</div>`;
    });

    document.getElementById("seatContainer").innerHTML = html;
});

document.addEventListener("click", e => {
    if (e.target.classList.contains("seat") &&
        !e.target.classList.contains("unavailable")) {

        e.target.classList.toggle("selected");
        let id = e.target.dataset.id;

        selectedSeats.includes(id)
            ? selectedSeats = selectedSeats.filter(x => x !== id)
            : selectedSeats.push(id);
    }
});

document.getElementById("btnBook").onclick = () => {
    if (selectedSeats.length === 0) {
        alert("Vui lòng chọn ít nhất 1 ghế!");
        return;
    }

    fetch("process_booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            movie_id: <?= $movie_id ?>,
            showtime_id: <?= $showtime_id ?>,
            seats: selectedSeats
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.need_login) {
            alert(data.message);
            location.href = "../login.php";
            return;
        }
        if (!data.success) {
            alert(data.message);
            return;
        }
        alert(data.message);
        location.href = "../thanhtoan/thanhtoan.php?order_id=" + data.order_id;
    });
};
</script>

</body>
</html>

