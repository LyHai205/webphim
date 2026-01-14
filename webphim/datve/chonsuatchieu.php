<?php
include "../includes/connect.php";
$movie_id = $_GET['movie_id'] ?? 0;

if ($movie_id == 0) {
    die("Thiếu thông tin phim!");
}

$movie_query = $conn->prepare("SELECT title FROM movies WHERE id = ?");
$movie_query->bind_param("i", $movie_id);
$movie_query->execute();
$movie_result = $movie_query->get_result();
$movie = $movie_result->fetch_assoc();

if (!$movie) {
    die("Không tìm thấy phim.");
}

// 2. Lấy danh sách suất chiếu của phim đó
$showtimes_query = $conn->prepare("
    SELECT st.id, st.show_time, st.price, r.room_name, r.room_type
    FROM showtimes st
    JOIN rooms r ON st.room_id = r.id
    WHERE st.movie_id = ? AND st.show_time >= NOW()
    ORDER BY st.show_time ASC
");
$showtimes_query->bind_param("i", $movie_id);
$showtimes_query->execute();
$showtimes_result = $showtimes_query->get_result();

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chọn Suất Chiếu</title>

    <!-- Bootstrap 5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    
</head>

<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="page-title">
            🎬 Suất Chiếu Phim
        </h1>
        <h4 class="movie-title mt-2">
            <?= htmlspecialchars($movie['title']) ?>
        </h4>
    </div>

    <?php if ($showtimes_result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($showtime = $showtimes_result->fetch_assoc()): 
                $formatted_time = date('H:i', strtotime($showtime['show_time']));
                $formatted_date = date('d/m/Y', strtotime($showtime['show_time']));
                $formatted_price = number_format($showtime['price'], 0, ',', '.') . ' VNĐ';
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card showtime-card h-100 shadow-lg">
                        <div class="card-body text-dark">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="showtime-time">
                                    <i class="bi bi-clock-fill"></i>
                                    <?= $formatted_time ?>
                                </span>
                                <span class="badge bg-primary">
                                    <?= $formatted_date ?>
                                </span>
                            </div>

                            <p class="mb-2">
                                <i class="bi bi-door-open-fill text-secondary"></i>
                                <strong>Phòng:</strong>
                                <?= htmlspecialchars($showtime['room_name']) ?>
                                (<?= htmlspecialchars($showtime['room_type']) ?>)
                            </p>

                            <p class="mb-3">
                                <i class="bi bi-cash-coin text-success"></i>
                                <strong>Giá vé:</strong>
                                <span class="badge bg-success price-badge">
                                    <?= $formatted_price ?>
                                </span>
                            </p>

                            <a href="datve.php?showtime_id=<?= $showtime['id'] ?>&movie_id=<?= $movie_id ?>"
                               class="btn btn-primary w-100 btn-book">
                                <i class="bi bi-ticket-perforated-fill"></i>
                                Chọn Ghế
                            </a>

                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Hiện tại chưa có suất chiếu nào cho phim này.
        </div>
    <?php endif; ?>

    <div class="text-center mt-5">
        <a href="../index.php" class="btn btn-outline-light btn-lg">
            <i class="bi bi-arrow-left-circle"></i>
            Quay lại danh sách phim
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
