<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckfinder.js"></script>
<?php
session_start();
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$pageTitle = 'Thêm mới sách';
$errors = [];
$success = '';

// Gia tri mac dinh cho form
$tenSach = trim($_POST['TenSach'] ?? '');
$moTa = $_POST['MoTa'] ?? ''; // Khong trim vi chua HTML tu CKEditor
$ngayCapNhat = $_POST['NgayCapNhat'] ?? date('Y-m-d');
$soLuongBan = intval($_POST['SoLuongBan'] ?? 1);
$giaBan = $_POST['GiaBan'] ?? '1';
$maCD = intval($_POST['MaCD'] ?? 0);
$maNXB = intval($_POST['MaNXB'] ?? 0);
$anhBiaTenFile = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tenSach === '') {
        $errors['TenSach'] = 'Tên sách không được để trống.';
    }

    // Kiem tra noi dung MoTa (loai bo HTML tags de kiem tra rong)
    if (trim(strip_tags($moTa)) === '') {
        $errors['MoTa'] = 'Mô tả không được để trống.';
    }

    if ($soLuongBan < 1) {
        $errors['SoLuongBan'] = 'Số lượng phải lớn hơn 0.';
    }

    $giaBanNumber = floatval($giaBan);
    if ($giaBanNumber < 1) {
        $errors['GiaBan'] = 'Giá bán phải lớn hơn 0.';
    }

    if ($maCD <= 0) {
        $errors['MaCD'] = 'Hãy chọn chủ đề.';
    }

    if ($maNXB <= 0) {
        $errors['MaNXB'] = 'Hãy chọn nhà xuất bản.';
    }

    // Xu ly upload anh bia
    if (isset($_FILES['AnhBia']) && $_FILES['AnhBia']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['AnhBia']['error'] === UPLOAD_ERR_OK) {
            $targetDir = __DIR__ . '/../Images/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $originalName = basename($_FILES['AnhBia']['name']);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($extension, $allowedTypes, true)) {
                $errors['AnhBia'] = 'Chỉ chấp nhận JPG, JPEG, PNG hoặc GIF.';
            } else {
                $newFileName = uniqid('book_', true) . '.' . $extension;
                $targetPath = $targetDir . $newFileName;

                if (move_uploaded_file($_FILES['AnhBia']['tmp_name'], $targetPath)) {
                    $anhBiaTenFile = $newFileName; // Luu ten file de ghi vao CSDL
                } else {
                    $errors['AnhBia'] = 'Không thể upload ảnh bìa.';
                }
            }
        } else {
            $errors['AnhBia'] = 'Có lỗi khi tải ảnh lên.';
        }
    } else {
        $errors['AnhBia'] = 'Hãy chọn ảnh bìa.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO sach (TenSach, MoTa, AnhBia, NgayCapNhat, SoLuongBan, GiaBan, MaCD, MaNXB) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssiddi', $tenSach, $moTa, $anhBiaTenFile, $ngayCapNhat, $soLuongBan, $giaBanNumber, $maCD, $maNXB);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Thêm mới thành công.';
                // Reset form sau khi luu thanh cong
                $tenSach = '';
                $moTa = '';
                $ngayCapNhat = date('Y-m-d');
                $soLuongBan = 1;
                $giaBan = '1';
                $maCD = 0;
                $maNXB = 0;
            } else {
                $errors['general'] = 'Không thể lưu dữ liệu. Vui lòng thử lại.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors['general'] = 'Không thể chuẩn bị truy vấn.';
        }
    }
}

// Lay danh sach chu de va NXB de hien thi tren form
$chuDes = [];
$nxbs = [];

$cdResult = mysqli_query($conn, 'SELECT MaCD, TenChuDe FROM chude ORDER BY TenChuDe');
if ($cdResult) {
    while ($row = mysqli_fetch_assoc($cdResult)) {
        $chuDes[] = $row;
    }
}

$nxbResult = mysqli_query($conn, 'SELECT MaNXB, TenNXB FROM nhaxuatban ORDER BY TenNXB');
if ($nxbResult) {
    while ($row = mysqli_fetch_assoc($nxbResult)) {
        $nxbs[] = $row;
    }
}

ob_start();
?>

<div class="container">
    <h4 class="text-center">THÊM MỚI SÁCH</h4>
    <hr>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form class="form-horizontal" method="POST" action="ThemSach.php" enctype="multipart/form-data">
        <div class="form-group row">
            <label for="TenSach" class="control-label col-md-2">Tên sách</label>
            <div class="col-md-10">
                <input type="text" name="TenSach" id="TenSach" class="form-control" value="<?php echo htmlspecialchars($tenSach, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (!empty($errors['TenSach'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['TenSach'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="MoTa" class="control-label col-md-2">Mô tả</label>
            <div class="col-md-10">
                <textarea name="MoTa" id="MoTa" class="form-control" rows="6"><?php echo htmlspecialchars($moTa, ENT_QUOTES, 'UTF-8'); ?></textarea>
                <?php if (!empty($errors['MoTa'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['MoTa'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="AnhBia" class="control-label col-md-2">Ảnh bìa</label>
            <div class="col-md-10">
                <input type="file" name="AnhBia" id="AnhBia" class="form-control" accept="image/*">
                <?php if (!empty($errors['AnhBia'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['AnhBia'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="NgayCapNhat" class="control-label col-md-2">Ngày cập nhật</label>
            <div class="col-md-10">
                <input type="date" name="NgayCapNhat" id="NgayCapNhat" class="form-control" value="<?php echo htmlspecialchars($ngayCapNhat, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
        </div>

        <div class="form-group row">
            <label for="SoLuongBan" class="control-label col-md-2">Số lượng</label>
            <div class="col-md-10">
                <input type="number" name="SoLuongBan" id="SoLuongBan" class="form-control" min="1" value="<?php echo htmlspecialchars((string)$soLuongBan, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (!empty($errors['SoLuongBan'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['SoLuongBan'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="GiaBan" class="control-label col-md-2">Giá bán</label>
            <div class="col-md-10">
                <input type="number" step="0.01" name="GiaBan" id="GiaBan" class="form-control" min="1" value="<?php echo htmlspecialchars($giaBan, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (!empty($errors['GiaBan'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['GiaBan'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="MaCD" class="control-label col-md-2">Chủ đề</label>
            <div class="col-md-10">
                <select name="MaCD" id="MaCD" class="form-control">
                    <option value="0">Chọn chủ đề</option>
                    <?php foreach ($chuDes as $cd): ?>
                        <option value="<?php echo intval($cd['MaCD']); ?>" <?php echo $maCD === intval($cd['MaCD']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cd['TenChuDe'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['MaCD'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['MaCD'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <label for="MaNXB" class="control-label col-md-2">Nhà xuất bản</label>
            <div class="col-md-10">
                <select name="MaNXB" id="MaNXB" class="form-control">
                    <option value="0">Chọn NXB</option>
                    <?php foreach ($nxbs as $nxb): ?>
                        <option value="<?php echo intval($nxb['MaNXB']); ?>" <?php echo $maNXB === intval($nxb['MaNXB']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($nxb['TenNXB'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['MaNXB'])): ?><span class="text-danger"><?php echo htmlspecialchars($errors['MaNXB'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-offset-2 col-md-10">
                <button type="submit" class="btn btn-success">Lưu</button>
                <a href="QuanLySach.php" class="btn btn-default">Trở về</a>
            </div>
        </div>
    </form>
</div>
<script>
setTimeout(function() {
    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace('MoTa');
    }
}, 100);
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/LayouttangvanhaiAdmin.php';
?>
