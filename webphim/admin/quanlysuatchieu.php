<?php
require_once '../includes/auth_admin.php';
include "../includes/connect.php";

/* ======================
   LẤY DỮ LIỆU PHỤ
====================== */
$movies = mysqli_query($conn, "SELECT id, title FROM movies ORDER BY title");
$rooms  = mysqli_query($conn, "
    SELECT id, room_name, room_type 
    FROM rooms 
    ORDER BY room_name
");

/* ======================
   XÓA SUẤT CHIẾU
   - KHÔNG cho xóa nếu đã bán vé
====================== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Kiểm tra đã bán vé chưa
    $check = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM tickets
        WHERE showtime_id = $id
    ");
    $row = mysqli_fetch_assoc($check);

    if ($row['total'] > 0) {
        echo "<script>
            alert('❌ Không thể xóa suất chiếu đã có vé bán!');
            window.location='quanlysuatchieu.php';
        </script>";
        exit;
    }

    // Chưa bán vé -> cho xóa
    mysqli_query($conn, "DELETE FROM showtime_seats WHERE showtime_id = $id");
    mysqli_query($conn, "DELETE FROM showtimes WHERE id = $id");

    header("Location: quanlysuatchieu.php");
    exit;
}

/*THÊM SUẤT CHIẾU
TỰ ĐỘNG TẠO GHẾ */
if (isset($_POST['add'])) {
    $movie_id  = intval($_POST['movie_id']);
    $room_id   = intval($_POST['room_id']);
    $show_time = $_POST['show_time'];
    $price     = floatval($_POST['price']);

    // Thêm suất chiếu
    mysqli_query($conn, "
        INSERT INTO showtimes(movie_id, room_id, show_time, price)
        VALUES ($movie_id, $room_id, '$show_time', $price)
    ");

    $showtime_id = mysqli_insert_id($conn);

    // Lấy ghế theo phòng
    $seats = mysqli_query($conn, "
        SELECT id
        FROM seats
        WHERE room_id = $room_id
    ");

    // Tạo ghế cho suất chiếu
    while ($seat = mysqli_fetch_assoc($seats)) {
        mysqli_query($conn, "
            INSERT INTO showtime_seats(showtime_id, seat_id, status)
            VALUES ($showtime_id, {$seat['id']}, 'available')
        ");
    }

    header("Location: quanlysuatchieu.php");
    exit;
}

/* ======================
   CẬP NHẬT SUẤT CHIẾU
====================== */
if (isset($_POST['update'])) {
    $id        = intval($_POST['id']);
    $movie_id  = intval($_POST['movie_id']);
    $room_id   = intval($_POST['room_id']);
    $show_time = $_POST['show_time'];
    $price     = floatval($_POST['price']);

    mysqli_query($conn, "
        UPDATE showtimes SET
            movie_id  = $movie_id,
            room_id   = $room_id,
            show_time = '$show_time',
            price     = $price
        WHERE id = $id
    ");

    header("Location: quanlysuatchieu.php");
    exit;
}

/* ======================
   DANH SÁCH SUẤT CHIẾU
====================== */
$showtimes = mysqli_query($conn, "
    SELECT  
        s.id,
        s.show_time,
        s.price,
        m.id        AS movie_id,
        m.title     AS movie_title,
        r.id        AS room_id,
        r.room_name,
        r.room_type
    FROM showtimes s
    JOIN movies m ON s.movie_id = m.id
    JOIN rooms  r ON s.room_id  = r.id
    ORDER BY m.title ASC, s.show_time ASC
");

ob_start();
?>




<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">📋 Danh sách suất chiếu</h5>
            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#showtimeModal"
                    onclick="openAddModal()">
                ➕ Thêm suất chiếu
            </button>
        </div>

        <?php
        $currentMovie = null;
        while ($row = mysqli_fetch_assoc($showtimes)):
            if ($currentMovie !== $row['movie_id']):
                if ($currentMovie !== null) echo '</tbody></table>';
        ?>

        <h5 class="fw-bold text-primary mt-4">🎬 <?= $row['movie_title'] ?></h5>

        <table class="table table-hover align-middle mt-2">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Phòng</th>
                    <th>Thời gian</th>
                    <th>Giá</th>
                    <th width="140">Hành động</th>
                </tr>
            </thead>
            <tbody>

        <?php
                $currentMovie = $row['movie_id'];
            endif;
        ?>

        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['room_name'] ?> (<?= $row['room_type'] ?>)</td>
            <td><?= date('d/m/Y H:i', strtotime($row['show_time'])) ?></td>
            <td><?= number_format($row['price']) ?>đ</td>
            <td>
                <button class="btn btn-sm btn-warning"
                        onclick='openEditModal(<?= json_encode([
                            "id" => $row["id"],
                            "movie_id" => $row["movie_id"],
                            "room_id" => $row["room_id"],
                            "show_time" => date("Y-m-d\TH:i", strtotime($row["show_time"])),
                            "price" => $row["price"]
                        ]) ?>)'>
                    Sửa
                </button>

                <a href="?delete=<?= $row['id'] ?>"
                   onclick="return confirm('Xóa suất chiếu này?')"
                   class="btn btn-sm btn-danger">
                    Xóa
                </a>
            </td>
        </tr>

        <?php endwhile; ?>
        </tbody>
        </table>

    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="showtimeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">➕ Thêm suất chiếu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="showtime_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phim</label>
                            <select name="movie_id" id="movie_id" class="form-select" required>
                                <?php mysqli_data_seek($movies, 0); ?>
                                <?php while ($m = mysqli_fetch_assoc($movies)): ?>
                                    <option value="<?= $m['id'] ?>"><?= $m['title'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phòng chiếu</label>
                            <select name="room_id" id="room_id" class="form-select" required>
                                <?php mysqli_data_seek($rooms, 0); ?>
                                <?php while ($r = mysqli_fetch_assoc($rooms)): ?>
                                    <option value="<?= $r['id'] ?>">
                                        <?= $r['room_name'] ?> (<?= $r['room_type'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Thời gian chiếu</label>
                            <input type="datetime-local" name="show_time"
                                   id="show_time" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá vé (VNĐ)</label>
                            <input type="number" name="price" id="price"
                                   class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="submitBtn" name="add">
                        Thêm suất chiếu
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Hủy
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = '➕ Thêm suất chiếu';
    document.getElementById('submitBtn').innerText = 'Thêm suất chiếu';
    document.getElementById('submitBtn').name = 'add';

    document.getElementById('showtime_id').value = '';
    document.getElementById('show_time').value = '';
    document.getElementById('price').value = '';
}

function openEditModal(data) {
    document.getElementById('modalTitle').innerText = '✏️ Chỉnh sửa suất chiếu';
    document.getElementById('submitBtn').innerText = 'Cập nhật';
    document.getElementById('submitBtn').name = 'update';

    document.getElementById('showtime_id').value = data.id;
    document.getElementById('movie_id').value = data.movie_id;
    document.getElementById('room_id').value = data.room_id;
    document.getElementById('show_time').value = data.show_time;
    document.getElementById('price').value = data.price;

    new bootstrap.Modal(document.getElementById('showtimeModal')).show();
}
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
$content = ob_get_clean();
include 'layout.php';

