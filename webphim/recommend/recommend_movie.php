<?php
session_start();
$title = "Lịch chiếu phim";
$hideSlider = true;
ob_start();
include "../includes/connect.php";

$user_id = $_SESSION['user_id'] ?? 0;

/* =============================
   CHƯA ĐĂNG NHẬP → PHIM HOT
============================= */
if ($user_id == 0) {

    $sql = "
        SELECT m.*, COUNT(o.id) AS total_orders
        FROM movies m
        LEFT JOIN showtimes s ON s.movie_id = m.id
        LEFT JOIN orders o ON o.showtime_id = s.id
        GROUP BY m.id
        ORDER BY total_orders DESC
        LIMIT 6
    ";

    $result = mysqli_query($conn, $sql);
}

/* =============================
   ĐÃ ĐĂNG NHẬP → RULE-BASED
============================= */
else {

    /* === 1. Thể loại yêu thích === */
    $favGenres = [];
    $q = mysqli_query($conn, "
        SELECT m.genre_id
        FROM orders o
        JOIN showtimes s ON o.showtime_id = s.id
        JOIN movies m ON s.movie_id = m.id
        WHERE o.user_id = $user_id
        GROUP BY m.genre_id
        ORDER BY COUNT(*) DESC
        LIMIT 3
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $favGenres[] = $r['genre_id'];
    }

    /* === 2. Phim đã xem === */
    $watched = [];
    $q = mysqli_query($conn, "
        SELECT DISTINCT m.id
        FROM orders o
        JOIN showtimes s ON o.showtime_id = s.id
        JOIN movies m ON s.movie_id = m.id
        WHERE o.user_id = $user_id
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $watched[] = $r['id'];
    }

    $genreList   = implode(',', $favGenres ?: [0]);
    $watchedList = implode(',', $watched ?: [0]);

    /* === 3. Gợi ý === */
    $sql = "
        SELECT m.*
        FROM movies m
        LEFT JOIN movie_comments c ON c.movie_id = m.id
        LEFT JOIN showtimes s ON s.movie_id = m.id
        LEFT JOIN orders o ON o.showtime_id = s.id
        WHERE m.id NOT IN ($watchedList)
        GROUP BY m.id
        ORDER BY 
            (
                IF(m.genre_id IN ($genreList), 50, 0)
                +
                IF(AVG(c.rating) >= 4, 30, 0)
                +
                COUNT(o.id) * 2
            ) DESC
        LIMIT 6
    ";

    $result = mysqli_query($conn, $sql);
}
?>
<!-- Styles consolidated into css/style.css -->
<div class="col-md-8 mt-5">
    <h2>🎯 Phim gợi ý cho bạn</h2>

    <div class="row">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($m = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card movie-card h-100">

                        <a href="/webphim/movie_detail.php?id=<?= $m['id']; ?>">
                            <img src="/webphim/images/<?= htmlspecialchars($m['poster']); ?>"
                                 onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($m['title']); ?>">
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="../movie_detail.php?id=<?= $m['id']; ?>">
                                    <?= htmlspecialchars($m['title']); ?>
                                </a>
                            </h5>

                            <a href="../datve/chonsuatchieu.php?movie_id=<?= $m['id']; ?>"
                               class="btn btn-primary btn-block mt-auto">
                                🎟 Chọn suất chiếu
                            </a>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-muted">Không có phim gợi ý phù hợp.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include '../includes/layout.php';