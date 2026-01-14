<?php
require_once '../includes/auth_admin.php';
include('../includes/connect.php');

/* =========================
   XÓA THỂ LOẠI
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM genres WHERE id = $id");
    header("Location: genres.php");
    exit;
}

/* =========================
   THÊM / CẬP NHẬT
========================= */
if (isset($_POST['save'])) {
    $id   = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name']);

    if ($id > 0) {
        mysqli_query($conn, "UPDATE genres SET name='$name' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO genres(name) VALUES ('$name')");
    }

    header("Location: genres.php");
    exit;
}

$genres = mysqli_query($conn, "SELECT * FROM genres ORDER BY id DESC");

/* =========================
   GIAO DIỆN
========================= */
ob_start();
?>

<h3 class="fw-bold mb-4">📂 Quản lý Thể loại</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">📋 Danh sách thể loại</h5>
            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#genreModal"
                    onclick="openAddModal()">
                ➕ Thêm thể loại
            </button>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Tên thể loại</th>
                    <th width="160" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($genres)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning"
                                onclick='openEditModal(<?= json_encode($row) ?>)'>
                            Sửa
                        </button>
                        <a href="?delete=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa thể loại này?')">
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
<div class="modal fade" id="genreModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">➕ Thêm thể loại</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="genre_id">

                    <div class="mb-3">
                        <label class="form-label">Tên thể loại</label>
                        <input type="text"
                               name="name"
                               id="genre_name"
                               class="form-control"
                               required
                               placeholder="Nhập tên thể loại">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="save" class="btn btn-primary" id="submitBtn">
                        Lưu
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
    document.getElementById('modalTitle').innerText = '➕ Thêm thể loại';
    document.getElementById('submitBtn').innerText = 'Thêm';
    document.getElementById('genre_id').value = '';
    document.getElementById('genre_name').value = '';
}

function openEditModal(data) {
    document.getElementById('modalTitle').innerText = '✏️ Sửa thể loại';
    document.getElementById('submitBtn').innerText = 'Cập nhật';
    document.getElementById('genre_id').value = data.id;
    document.getElementById('genre_name').value = data.name;

    new bootstrap.Modal(document.getElementById('genreModal')).show();
}
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
