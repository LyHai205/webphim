<?php
include __DIR__ . "/connect.php";


$sql = "
    SELECT id, title, poster
    FROM movies
    WHERE is_active = 1
    ORDER BY so_luong_da_dat DESC
    LIMIT 4
";

$result = mysqli_query($conn, $sql);
?>

<div class="col-md-2 mb-4">
    <div class="card p-3">
        <h5 class="mb-3">🎬 Phim nổi bật</h5>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="mb-3 text-center">
                <img 
                    class="img-fluid rounded"
                    src="/webphim/images/<?php echo $row['poster']; ?>"
                    onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                    alt="<?php echo $row['title']; ?>"
                >
                <p class="mt-2 mb-0">
                    <strong><?php echo $row['title']; ?></strong>
                </p>
            </div>
        <?php } ?>

    </div>
</div>
