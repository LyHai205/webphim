<?php
$title = "Kết quả tìm kiếm";
$hideHomeSections = true;
ob_start();

include "includes/connect.php";

$q = trim($_GET['q'] ?? '');

if ($q === '') {
    echo "<p class='text-muted'>Không có từ khóa tìm kiếm.</p>";
    $content = ob_get_clean();
    include "includes/layout.php";
    exit;
}

$sql = "
    SELECT DISTINCT
        m.id,
        m.title,
        m.poster,
        m.duration
    FROM movies m
    LEFT JOIN genres g ON m.genre_id = g.id
    WHERE m.is_active = 1
      AND (
            m.title LIKE ?
            OR g.name LIKE ?
          )
";

$stmt = mysqli_prepare($conn, $sql);
$like = "%$q%";
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!-- Styles consolidated into css/style.css -->
<div class="col-md-8">
    <h2 class="mb-4">
        🔍 Kết quả tìm kiếm:
        <span class="text-info fw-bold">
            <?= htmlspecialchars($q) ?>
        </span>
    </h2>

    <div class="row">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card movie-card h-100">

                        <a href="movie_detail.php?id=<?= $row['id']; ?>">
                            <img
                                src="/webphim/images/<?= htmlspecialchars($row['poster']); ?>"
                                onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($row['title']); ?>"
                            >
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="movie_detail.php?id=<?= $row['id']; ?>">
                                    <?= htmlspecialchars($row['title']); ?>
                                </a>
                            </h5>

                            <p class="card-text text-white">
                                ⏱ Thời lượng: <?= $row['duration']; ?> phút
                            </p>

                            <a href="datve/chonsuatchieu.php?movie_id=<?= $row['id']; ?>"
                               class="btn btn-primary btn-block mt-auto">
                                🎟 Chọn suất chiếu
                            </a>
                        </div>

                    </div>
                </div>
            <?php } ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-muted">
                    ❌ Không tìm thấy phim phù hợp với từ khóa:
                    <strong><?= htmlspecialchars($q) ?></strong>
                </p>
            </div>
        <?php endif; ?>

    </div>
</div>


<?php
$content = ob_get_clean();
include "includes/layout.php";
