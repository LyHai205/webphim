<?php
include 'includes/connect.php';
$sql = "SELECT movies.*, genres.name AS genre_name
        FROM movies
        LEFT JOIN genres ON movies.genre_id = genres.id
        WHERE movies.is_active = 1
        ORDER BY movies.created_at DESC";

$result = mysqli_query($conn, $sql);
$movies = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BETU CINEMA</title>
    <link rel="stylesheet" href="/webphim/css/style.css" />
    <link rel="stylesheet" 
          href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>

    <!-- Styles consolidated into css/style.css -->


</head>

<body>
 <?php
include "includes/nav.php";
?>
    <div class="container mt-5">
        <h2 class="mb-4 font-weight-bold">🎬 Tất Cả Phim Đang Chiếu</h2>

        <div class="row">

        <?php if (!empty($movies)): ?>
            <?php foreach ($movies as $movie):

                $title    = htmlspecialchars($movie['title']);
                $poster   = htmlspecialchars($movie['poster'] ?? 'default.jpg');
                $duration = htmlspecialchars($movie['duration'] ?? 'N/A');
                $trailer  = htmlspecialchars($movie['trailer'] ?? '#');
                $release  = htmlspecialchars($movie['release_date'] ?? 'Đang cập nhật');
                $genre    = htmlspecialchars($movie['genre_name'] ?? 'Không xác định');

            ?>

            <div class="col-6 col-md-3 mb-4">
                <div class="card movie-card h-100">

                    <a href="<?= $trailer ?>" target="_blank">
                            <img src="/webphim/images/<?= $poster ?>" 
                                onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                                class="card-img-top"
                                alt="<?= $title ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <span class="genre-tag"><?= $genre ?></span>

                        <h5 class="card-title"><?= $title ?></h5>

                        <p class="card-text mb-1">
                            <strong>⏱ Thời lượng:</strong> <?= $duration ?> phút
                        </p>

                        <p class="card-text mb-3">
                            <strong>📅 Khởi chiếu:</strong> <?= $release ?>
                        </p>

                        <!-- NÚT ĐẶT VÉ -->
                        <a href="datve/chonsuatchieu.php?movie_id=<?= $movie['id'] ?>" 
                           class="btn btn-primary btn-block mt-auto">
                            🎟 Đặt vé
                        </a>
                    </div>

                </div>
            </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>Hiện chưa có phim nào trong hệ thống.</p>
            </div>
        <?php endif; ?>

        </div>
    </div>

    <?php
    include 'includes/footer.php';
    ?> 
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
            