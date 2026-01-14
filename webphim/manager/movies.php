<?php
session_start();

/* =====================
   KIỂM TRA QUYỀN MANAGER
===================== */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================
   KIỂM TRA ĐĂNG NHẬP
===================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

/* =====================
   KIỂM TRA QUYỀN MANAGER
   role_id = 3
===================== */
if ((int)$_SESSION['role_id'] !== 3) {
    header("Location: ../403.php"); // hoặc ../index.php
    exit;
}


include __DIR__ . "/../includes/connect.php";

$currentPage = 'movies';

/* =====================
   LẤY THỂ LOẠI
===================== */
$genres = mysqli_query($conn, "SELECT * FROM genres");

/* =====================
   XÓA PHIM
===================== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poster FROM movies WHERE id=$id"));
    if ($old && $old['poster'] && file_exists(__DIR__ . "/../images/" . $old['poster'])) {
        unlink(__DIR__ . "/../images/" . $old['poster']);
    }

    mysqli_query($conn, "DELETE FROM movies WHERE id=$id");
    header("Location: movies.php");
    exit;
}

/* =====================
   THÊM PHIM
===================== */
if (isset($_POST['add'])) {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $duration    = intval($_POST['duration']);
    $trailer     = $_POST['trailer'];
    $release     = $_POST['release_date'];
    $genre_id    = intval($_POST['genre_id']);

    $posterName = null;
    if (!empty($_FILES['poster']['name'])) {
        $posterName = time() . '_' . $_FILES['poster']['name'];
        move_uploaded_file(
            $_FILES['poster']['tmp_name'],
            __DIR__ . "/../images/" . $posterName
        );
    }

    mysqli_query($conn, "
        INSERT INTO movies(title, description, duration, poster, trailer, release_date, genre_id)
        VALUES (
            '$title',
            '$description',
            $duration,
            '$posterName',
            '$trailer',
            '$release',
            $genre_id
        )
    ");

    header("Location: movies.php");
    exit;
}

/* =====================
   CẬP NHẬT PHIM
===================== */
if (isset($_POST['update'])) {
    $id          = intval($_POST['id']);
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $duration    = intval($_POST['duration']);
    $trailer     = $_POST['trailer'];
    $release     = $_POST['release_date'];
    $genre_id    = intval($_POST['genre_id']);

    $posterSql = "";
    if (!empty($_FILES['poster']['name'])) {
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poster FROM movies WHERE id=$id"));
        if ($old && $old['poster'] && file_exists(__DIR__ . "/../images/" . $old['poster'])) {
            unlink(__DIR__ . "/../images/" . $old['poster']);
        }

        $posterName = time() . '_' . $_FILES['poster']['name'];
        move_uploaded_file(
            $_FILES['poster']['tmp_name'],
            __DIR__ . "/../images/" . $posterName
        );
        $posterSql = ", poster='$posterName'";
    }

    mysqli_query($conn, "
        UPDATE movies SET
            title='$title',
            description='$description',
            duration=$duration,
            trailer='$trailer',
            release_date='$release',
            genre_id=$genre_id
            $posterSql
        WHERE id=$id
    ");

    header("Location: movies.php");
    exit;
}

/* =====================
   DANH SÁCH PHIM
===================== */
$movies = mysqli_query($conn, "
    SELECT m.*, g.name AS genre_name
    FROM movies m
    LEFT JOIN genres g ON m.genre_id = g.id
    ORDER BY m.id DESC
");

/* =====================
   GIAO DIỆN
===================== */
ob_start();
?>

<h3 class="fw-bold mb-4">🎬 Quản lý phim</h3>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#movieModal">
    ➕ Thêm phim
</button>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Poster</th>
                    <th>Tên</th>
                    <th>Thể loại</th>
                    <th>Thời lượng</th>
                    <th width="160">Hành động</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($m = mysqli_fetch_assoc($movies)): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td>
                        <?php if ($m['poster']): ?>
                            <img src="../images/<?= $m['poster'] ?>" width="60">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($m['title']) ?></td>
                    <td><?= $m['genre_name'] ?></td>
                    <td><?= $m['duration'] ?>'</td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#movieModal"
                                data-id="<?= $m['id'] ?>"
                                data-title="<?= htmlspecialchars($m['title']) ?>"
                                data-description="<?= htmlspecialchars($m['description']) ?>"
                                data-duration="<?= $m['duration'] ?>"
                                data-trailer="<?= htmlspecialchars($m['trailer']) ?>"
                                data-release="<?= $m['release_date'] ?>"
                                data-genre="<?= $m['genre_id'] ?>"
                                data-poster="<?= $m['poster'] ?>">
                            Sửa
                        </button>

                        <a href="?delete=<?= $m['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa phim này?')">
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
<div class="modal fade" id="movieModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">🎬 Thông tin phim</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="movie_id">

        <div class="mb-3">
            <label>Tên phim</label>
            <input type="text" name="title" id="movie_title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="description" id="movie_description" class="form-control"></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Thời lượng</label>
                <input type="number" name="duration" id="movie_duration" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Ngày phát hành</label>
                <input type="date" name="release_date" id="movie_release" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label>Trailer</label>
            <input type="text" name="trailer" id="movie_trailer" class="form-control">
        </div>

        <div class="mb-3">
            <label>Thể loại</label>
            <select name="genre_id" id="movie_genre" class="form-select">
                <?php mysqli_data_seek($genres, 0); while ($g = mysqli_fetch_assoc($genres)): ?>
                    <option value="<?= $g['id'] ?>"><?= $g['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div id="oldPoster" class="mb-2"></div>

        <div class="mb-3">
            <label>Poster</label>
            <input type="file" name="poster" class="form-control">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="add" id="btnAdd" class="btn btn-primary">Thêm</button>
        <button type="submit" name="update" id="btnUpdate" class="btn btn-warning d-none">Cập nhật</button>
      </div>
    </form>
  </div>
</div>

<script>
const modal = document.getElementById('movieModal');
const btnAdd = document.getElementById('btnAdd');
const btnUpdate = document.getElementById('btnUpdate');
const oldPoster = document.getElementById('oldPoster');

modal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;

    if (!btn || !btn.dataset.id) {
        document.querySelector('#movieModal form').reset();
        btnAdd.classList.remove('d-none');
        btnUpdate.classList.add('d-none');
        oldPoster.innerHTML = '';
        return;
    }

    movie_id.value = btn.dataset.id;
    movie_title.value = btn.dataset.title;
    movie_description.value = btn.dataset.description;
    movie_duration.value = btn.dataset.duration;
    movie_trailer.value = btn.dataset.trailer;
    movie_release.value = btn.dataset.release;
    movie_genre.value = btn.dataset.genre;

    oldPoster.innerHTML = `<img src="../images/${btn.dataset.poster}" width="120" class="rounded mb-2">`;

    btnAdd.classList.add('d-none');
    btnUpdate.classList.remove('d-none');
});
</script>

<?php
$content = ob_get_clean();
include "includes/layout.php";

