<?php
session_start();
include 'includes/connect.php';

$title = "Lịch chiếu phim";
$hideSlider = true;

ob_start();

$sql = "
SELECT 
    s.id,
    s.show_time,
    s.price,
    s.room_id,
    m.title AS movie_title
FROM showtimes s
JOIN movies m ON s.movie_id = m.id
ORDER BY s.show_time ASC
";

$result = $conn->query($sql);
?>



<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="schedule-box reveal-on-scroll">
            <h2>🎬 Lịch chiếu phim</h2>

            <?php if ($result->num_rows == 0): ?>
                <div class="alert alert-info text-center">
                    Hiện chưa có suất chiếu nào
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Phim</th>
                                <th>Phòng</th>
                                <th>Suất chiếu</th>
                                <th>Giá vé</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['movie_title']) ?></td>
                                <td class="text-center">Phòng <?= $row['room_id'] ?></td>
                                <td class="text-center">
                                    <?= date('d/m/Y', strtotime($row['show_time'])) ?><br>
                                    <strong><?= date('H:i', strtotime($row['show_time'])) ?></strong>
                                </td>
                                <td class="price text-center">
                                    <?= number_format($row['price']) ?>đ
                                </td>
                                <td class="text-center">
                                   <a href="datve/datve.php?showtime_id=<?= $row['id'] ?>"
   class="btn-book">
    Đặt vé
</a>

                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Cấu hình: hiện ra khi dòng đó vào màn hình 20%
    const observerOptions = {
        threshold: 0.2,
        rootMargin: "0px 0px -50px 0px" 
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Cuộn tới dòng nào, dòng đó hiện
                entry.target.classList.add('show');
            } else {
                // Cuộn qua hoặc cuộn ngược lại, dòng đó ẩn đi ngay
                entry.target.classList.remove('show');
            }
        });
    }, observerOptions);

    // Tìm tất cả các dòng TR và đưa vào danh sách theo dõi riêng lẻ
    const allRows = document.querySelectorAll('.table tbody tr');
    allRows.forEach(row => {
        observer.observe(row);
    });
});
</script>>
<?php
$content = ob_get_clean();
include 'includes/layout.php';

