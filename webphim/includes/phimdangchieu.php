<?php
include_once "includes/connect.php";

/*
  Lấy phim đang có suất chiếu (chưa qua giờ)
*/
$sql = "
SELECT
    m.id AS movie_id,
    m.title,
    m.poster,
    m.duration,
    MIN(s.show_time) AS next_showtime
FROM movies m
JOIN showtimes s ON s.movie_id = m.id
WHERE m.is_active = 1
  AND s.show_time >= NOW()
GROUP BY m.id
ORDER BY next_showtime ASC
LIMIT 6
";

$result = mysqli_query($conn, $sql);
?>

<!-- Styles consolidated into css/style.css -->


<div class="col-md-8">
    <h2 class="mb-4"> Phim đang chiếu</h2>
    <div class="row">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card movie-card h-100">

                        <a href="movie_detail.php?id=<?= $row['movie_id']; ?>">
                               <img src="/webphim/images/<?= htmlspecialchars($row['poster']); ?>"
                                   onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                                   class="card-img-top"
                                   alt="<?= htmlspecialchars($row['title']); ?>">
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="movie_detail.php?id=<?= $row['movie_id']; ?>">
                                    <?= htmlspecialchars($row['title']); ?>
                                </a>
                            </h5>

                            <p class="card-text text-white">
                                Thời lượng: <?= $row['duration']; ?> phút
                            </p>

                            <p class="card-text text-white">
                                Suất chiếu gần nhất:
                                <?= date('d/m/Y H:i', strtotime($row['next_showtime'])); ?>
                            </p>

                            <a href="datve/chonsuatchieu.php?movie_id=<?= $row['movie_id']; ?>"
                               class="btn btn-primary btn-block mt-auto">
                                🎟 Chọn suất chiếu
                            </a>
                        </div>

                    </div>
                </div>
            <?php } ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-muted">Hiện tại chưa có phim nào đang chiếu.</p>
            </div>
        <?php endif; ?>

    </div>
</div>
