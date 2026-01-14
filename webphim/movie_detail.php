<?php
session_start();
include 'includes/connect.php';

// KIỂM TRA ID PHIM
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Phim không tồn tại.");
}

$movie_id = (int) $_GET['id'];

// LẤY THÔNG TIN PHIM + THỂ LOẠI
$sql = "
SELECT m.*, g.name AS genre_name
FROM movies m
LEFT JOIN genres g ON m.genre_id = g.id
WHERE m.id = $movie_id
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Không tìm thấy phim.");
}

$movie = mysqli_fetch_assoc($result);

// GÁN BIẾN
$title       = htmlspecialchars($movie['title']);
$poster      = htmlspecialchars($movie['poster']);
$duration    = htmlspecialchars($movie['duration']);
$genre       = htmlspecialchars($movie['genre_name'] ?? 'Không xác định');
$release     = htmlspecialchars($movie['release_date']);
$description = htmlspecialchars($movie['description'] ?? 'Chưa có mô tả');
$trailer     = htmlspecialchars($movie['trailer']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?> | BETU CINEMA</title>

    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>

    <!-- Styles moved to css/style.css for consistency -->
</head>

<body>

<div class="container movie-detail">
    <div class="row">

        <!-- POSTER -->
        <div class="col-md-4">
              <img src="/webphim/images/<?= $poster ?>" class="movie-poster"
                  onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';">
        </div>

        <!-- THÔNG TIN PHIM -->
        <div class="col-md-8">
            <h1><?= $title ?></h1>

            <span class="genre-tag"><?= $genre ?></span>

            <p><strong>⏱ Thời lượng:</strong> <?= $duration ?> phút</p>
            <p><strong>📅 Khởi chiếu:</strong> <?= $release ?></p>

            <hr>

            <p><?= $description ?></p>

            <a href="datve/chonsuatchieu.php?movie_id=<?= $movie_id ?>"
               class="btn btn-book btn-block mt-4">
                🎟 Chọn suất chiếu
            </a>
        </div>

    </div>

    <!-- TRAILER -->
    <div class="row mt-5">
        <div class="col-12">
            <h3>🎬 Trailer</h3>
            <iframe src="<?= $trailer ?>" allowfullscreen></iframe>
        </div>
    </div>
<?php
$canComment = false;

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];

    $check = $conn->prepare("
        SELECT 1
        FROM orders o
        JOIN showtimes s ON o.showtime_id = s.id
        WHERE o.user_id = ?
          AND o.movie_id = ?
          AND o.status = 'paid'
          AND s.show_time < NOW()
        LIMIT 1
    ");
    $check->bind_param("ii", $uid, $movie_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $canComment = true;
    }
}
?>

    <!-- =======================
         BÌNH LUẬN PHIM
    ======================== -->
    <div class="row mt-5">
    <div class="col-12">
        <h3>💬 Bình luận</h3>

        <?php if (!isset($_SESSION['user_id'])): ?>

            <p>🔒 <a href="login.php">Đăng nhập</a> để bình luận</p>

        <?php elseif (!$canComment): ?>

            <div class="alert alert-warning">
                🎟 Chỉ khách hàng <b>đã xem phim</b> (đã mua vé & suất chiếu kết thúc)
                mới được phép bình luận.
            </div>

        <?php else: ?>

            <form action="comment_add.php" method="POST" class="mb-4">
                <input type="hidden" name="movie_id" value="<?= $movie_id ?>">

                <div class="form-group">
                    <label>Đánh giá</label>
                    <select name="rating" class="form-control w-25">
                        <option value="5">⭐⭐⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="1">⭐</option>
                    </select>
                </div>

                <div class="form-group">
                    <textarea name="content"
                              class="form-control"
                              placeholder="Chia sẻ cảm nhận sau khi xem phim..."
                              required></textarea>
                </div>

                <button class="btn btn-book">Gửi bình luận</button>
            </form>

        <?php endif; ?>

        <?php
        $comments = mysqli_query($conn, "
            SELECT c.*, u.names
            FROM movie_comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.movie_id = $movie_id
            ORDER BY c.created_at DESC
        ");

        while ($c = mysqli_fetch_assoc($comments)):
        ?>
            <div class="comment-box mt-3 p-3 rounded"
                 style="background:#102a43;">
                <b><?= htmlspecialchars($c['names']) ?></b>
                <span><?= str_repeat("⭐", (int)$c['rating']) ?></span>

                <p class="mt-2">
                    <?= nl2br(htmlspecialchars($c['content'])) ?>
                </p>

                <small class="text-muted">
                    <?= date("d/m/Y H:i", strtotime($c['created_at'])) ?>
                </small>
            </div>
        <?php endwhile; ?>

    </div>
</div>


</div>

</body>
</html>
