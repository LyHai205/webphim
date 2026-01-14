<?php
include "tangvanhai.Includes/tangvanhai_connectdb.inc";
session_start();
$title = "Đăng Ký";
$thongbao = "";
$loai_thongbao = "";
$TaiKhoan = "";
$MatKhau = "";
$MatKhauLap = "";
$Email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $TaiKhoan = isset($_POST['TaiKhoan']) ? trim($_POST['TaiKhoan']) : '';
    $MatKhau = isset($_POST['MatKhau']) ? $_POST['MatKhau'] : '';
    $MatKhauLap = isset($_POST['MatKhauLap']) ? $_POST['MatKhauLap'] : '';
    $Email = isset($_POST['Email']) ? trim($_POST['Email']) : '';

    // Kiểm tra validation
    if ($TaiKhoan === '' || $MatKhau === '' || $MatKhauLap === '' || $Email === '') {
        $thongbao = 'Vui lòng điền đầy đủ thông tin!';
        $loai_thongbao = 'danger';
    } elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $thongbao = 'Email không hợp lệ.';
        $loai_thongbao = 'danger';
    } elseif (strlen($MatKhau) < 6) {
        $thongbao = 'Mật khẩu phải có ít nhất 6 ký tự.';
        $loai_thongbao = 'danger';
    } elseif ($MatKhau !== $MatKhauLap) {
        $thongbao = 'Mật khẩu xác nhận không khớp.';
        $loai_thongbao = 'danger';
    } else {
        // Kiểm tra xem tài khoản đã tồn tại chưa
        $sql_check = "SELECT * FROM KhachHang WHERE TaiKhoan = ? OR Email = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);
        if ($stmt_check) {
            mysqli_stmt_bind_param($stmt_check, 'ss', $TaiKhoan, $Email);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);
            if (mysqli_num_rows($result_check) > 0) {
                // xác định loại trùng
                $row_exist = mysqli_fetch_assoc($result_check);
                if ($row_exist['TaiKhoan'] === $TaiKhoan) {
                    $thongbao = 'Tài khoản này đã tồn tại!';
                } else {
                    $thongbao = 'Email này đã được sử dụng!';
                }
                $loai_thongbao = 'danger';
            } else {
                // Thêm người dùng mới vào database (mã hóa mật khẩu)
                $sql_insert = "INSERT INTO KhachHang (TaiKhoan, MatKhau, Email) VALUES (?, ?, ?)";
                $stmt_insert = mysqli_prepare($conn, $sql_insert);
                if ($stmt_insert) {
                    $MatKhauHashed = password_hash($MatKhau, PASSWORD_DEFAULT);
                    mysqli_stmt_bind_param($stmt_insert, 'sss', $TaiKhoan, $MatKhauHashed, $Email);
                    if (mysqli_stmt_execute($stmt_insert)) {
                        // Sau khi đăng ký thành công, chuyển hướng về trang đăng nhập
                        header('Location: /tangvanhai_GK/dangnhap.php?registered=1');
                        exit();
                    } else {
                        $thongbao = 'Đã xảy ra lỗi khi tạo tài khoản. Vui lòng thử lại.';
                        $loai_thongbao = 'danger';
                    }
                    mysqli_stmt_close($stmt_insert);
                } else {
                    $thongbao = 'Lỗi hệ thống. Vui lòng thử lại sau.';
                    $loai_thongbao = 'danger';
                }
            }
            mysqli_stmt_close($stmt_check);
        } else {
            $thongbao = 'Lỗi hệ thống. Vui lòng thử lại sau.';
            $loai_thongbao = 'danger';
        }
    }
}

ob_start();
?>

<div class="row">
  <div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
    <div class="panel panel-success" style="margin-top:40px;">
            <div class="panel-heading"><h3 class="panel-title">Đăng Ký Tài Khoản</h3></div>
            <div class="panel-body">
                <?php if ($thongbao !== ''): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($loai_thongbao); ?>" role="alert">
                        <?php echo htmlspecialchars($thongbao); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="" role="form">
                    <div class="form-group">
                        <label for="TaiKhoan">Tài khoản</label>
                        <input type="text" class="form-control" id="TaiKhoan" name="TaiKhoan" value="<?php echo htmlspecialchars($TaiKhoan); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="Email">Email</label>
                        <input type="email" class="form-control" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="MatKhau">Mật khẩu</label>
                        <input type="password" class="form-control" id="MatKhau" name="MatKhau" required>
                    </div>
                    <div class="form-group">
                        <label for="MatKhauLap">Nhập lại mật khẩu</label>
                        <input type="password" class="form-control" id="MatKhauLap" name="MatKhauLap" required>
                    </div>
                    <button type="submit" class="btn btn-success">Đăng ký</button>
                    <a class="btn btn-default" href="/tangvanhai_GK/dangnhap.php">Đăng nhập</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>