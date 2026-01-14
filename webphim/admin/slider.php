<?php
require_once '../includes/auth_admin.php';
include "../includes/connect.php";

/* =========================
   XÓA SLIDER
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AnhSL FROM slider WHERE id=$id"));
    if ($q && file_exists("../images/" . $q['AnhSL'])) {
        unlink("../images/" . $q['AnhSL']);
    }

    mysqli_query($conn, "DELETE FROM slider WHERE id=$id");
    header("Location: slider.php");
    exit;
}

/* =========================
   THÊM / CẬP NHẬT
========================= */
if (isset($_POST['save'])) {
    $id   = intval($_POST['id'] ?? 0);
    $mota = trim($_POST['mota']);

    // THÊM
    if ($id == 0) {
        $file = $_FILES['AnhSL']['name'];
        $tmp  = $_FILES['AnhSL']['tmp_name'];
        $newName = time() . "_" . $file;

        move_uploaded_file($tmp, "../images/" . $newName);

        mysqli_query($conn,
            "INSERT INTO slider(AnhSL, mota) VALUES('$newName','$mota')"
        );
    }
    // SỬA
    else {
        if (!empty($_FILES['AnhSL']['name'])) {
            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AnhSL FROM slider WHERE id=$id"));
            if ($old && file_exists("../images/" . $old['AnhSL'])) {
                unlink("../images/" . $old['AnhSL']);
            }

            $file = $_FILES['AnhSL']['name'];
            $tmp  = $_FILES['AnhSL']['tmp_name'];
            $newName = time() . "_" . $file;
            move_uploaded_file($tmp, "../images/" . $newName);

            $sql = "UPDATE slider SET AnhSL='$newName', mota='$mota' WHERE id=$id";
        } else {
            $sql = "UPDATE slider SET mota='$mota' WHERE id=$id";
        }

        mysqli_query($conn, $sql);
    }

    header("Location: slider.php");
    exit;
}

$slider = mysqli_query($conn, "SELECT * FROM slider ORDER BY id DESC");

/* =========================
   GIAO DIỆN
========================= */
ob_start();
?>

<h3 class="fw-bold mb-4">🖼️ Quản lý Slider</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">📋 Danh sách Slider</h5>
            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#sliderModal"
                    onclick="openAddModal()">
                ➕ Thêm slider
            </button>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="70">ID</th>
                    <th width="160">Ảnh</th>
                    <th>Mô tả</th>
                    <th width="150" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($slider)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <img src="../images/<?= $row['AnhSL'] ?>"
                             class="img-thumbnail"
                             style="max-width:120px">
                    </td>
                    <td><?= htmlspecialchars($row['mota']) ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning"
                                onclick='openEditModal(<?= json_encode($row) ?>)'>
                            Sửa
                        </button>
                        <a href="?delete=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa slider này?')">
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
<div class="modal fade" id="sliderModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">➕ Thêm slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="slider_id">

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <input type="text"
                               name="mota"
                               id="slider_mota"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ảnh slider</label>
                        <input type="file"
                               name="AnhSL"
                               id="slider_image"
                               class="form-control">
                    </div>

                    <div id="previewBox" class="mt-3 d-none">
                        <label class="form-label">Ảnh hiện tại</label><br>
                        <img id="previewImg"
                             src=""
                             class="img-fluid rounded"
                             style="max-height:180px">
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
    document.getElementById('modalTitle').innerText = '➕ Thêm slider';
    document.getElementById('submitBtn').innerText = 'Thêm';
    document.getElementById('slider_id').value = '';
    document.getElementById('slider_mota').value = '';
    document.getElementById('slider_image').required = true;

    document.getElementById('previewBox').classList.add('d-none');
}

function openEditModal(data) {
    document.getElementById('modalTitle').innerText = '✏️ Sửa slider';
    document.getElementById('submitBtn').innerText = 'Cập nhật';
    document.getElementById('slider_id').value = data.id;
    document.getElementById('slider_mota').value = data.mota;
    document.getElementById('slider_image').required = false;

    document.getElementById('previewImg').src = '../images/' + data.AnhSL;
    document.getElementById('previewBox').classList.remove('d-none');

    new bootstrap.Modal(document.getElementById('sliderModal')).show();
}
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
