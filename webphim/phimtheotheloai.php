<?php
session_start();
include 'includes/connect.php';

$title = "Phim theo thể loại";
$hideSlider = true;

ob_start();

include "includes/connect.php";

$genreId = intval($_GET['id'] ?? 0);
if ($genreId <= 0) {
    die("Không tìm thấy thể loại");
}

// Lấy thông tin thể loại
$sqlGenre = "SELECT name FROM genres WHERE id = $genreId";
$resultGenre = mysqli_query($conn, $sqlGenre);

if (!$resultGenre || mysqli_num_rows($resultGenre) == 0) {
    die("Thể loại không tồn tại");
}

$genre = mysqli_fetch_assoc($resultGenre);
$genreName = $genre['name'];

// Lấy danh sách phim
$sqlMovies = "
    SELECT id, title, poster 
    FROM movies 
    WHERE genre_id = $genreId AND is_active = 1
    ORDER BY created_at DESC
";
$movies = mysqli_query($conn, $sqlMovies);
?>
<!-- Styles consolidated into css/style.css -->
<div class="col-md-8">

    <!-- TIÊU ĐỀ -->
    <div class="genre-header mb-4">
        <h2 class="genre-title text-white">
             Phim thể loại <span class="text-white"><?= htmlspecialchars($genreName) ?></span>
        </h2>
    </div>

    <div class="row g-4">
        <?php if ($movies && mysqli_num_rows($movies) > 0): ?>
        <?php while ($m = mysqli_fetch_assoc($movies)): ?>
            <div class="col-md-4 mb-4">
                <div class="card movie-card h-100">

                    <a href="movie_detail.php?id=<?= $m['id']; ?>">
                            <img src="/webphim/images/<?= htmlspecialchars($m['poster']); ?>"
                                onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($m['title']); ?>">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="movie_detail.php?id=<?= $m['id']; ?>">
                                <?= htmlspecialchars($m['title']); ?>
                            </a>
                        </h5>

                        <a href="movie_detail.php?id=<?= $m['id']; ?>"
                           class="btn btn-primary btn-block mt-auto">
                            🎬 Chi tiết
                        </a>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <p class="text-muted">Không có phim thuộc thể loại này.</p>
        </div>
    <?php endif; ?>
    </div>
</div>


<?php
$content = ob_get_clean();
include "includes/layout.php";
