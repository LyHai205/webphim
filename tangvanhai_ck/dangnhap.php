
<?php
include "tangvanhai.Includes/tangvanhai_connectdb.inc";
session_start();
$title = "Đăng Nhập";
$thongbao = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $TenDN = isset($_POST['TenDN']) ? trim($_POST['TenDN']) : '';
    $MatKhau = isset($_POST['MatKhau']) ? $_POST['MatKhau'] : '';
    

    if ($TenDN === '' || $MatKhau === '') {
        $thongbao = 'Tên đăng nhập và mật khẩu không được để trống.';
    } else {
        // Lấy dữ liệu user từ TaiKhoan
        $sql = "SELECT * FROM KhachHang WHERE TaiKhoan = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $TenDN);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                // Kiểm tra mật khẩu bằng password_verify
                if (password_verify($MatKhau, $row['MatKhau']) || $MatKhau === $row['MatKhau']) {

                    $_SESSION['user'] = $row;
                    $_SESSION['UserName'] = isset($row['TaiKhoan']) ? $row['TaiKhoan'] : $TenDN;
                    // Lưu cookie nếu chọn "Nhớ tôi"
                    if (isset($_POST['remember']) && $_POST['remember'] === 'on') {
                        setcookie('TenDN', $TenDN, time() + (30 * 24 * 60 * 60), '/');
                    }
                    mysqli_stmt_close($stmt);
                    header('Location: index.php');
                    exit();
                } else {
                    $thongbao = 'Tên đăng nhập hoặc mật khẩu không đúng.';
                }
            } else {
                $thongbao = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $thongbao = 'Lỗi hệ thống. Vui lòng thử lại sau.';
        }
    }
}

ob_start();
?>

<div class="row">
  <div class="col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
    <div class="panel panel-primary" style="margin-top:40px;">
      <div class="panel-heading">
        <h3 class="panel-title text-center">ĐĂNG NHẬP</h3>
      </div>
      <div class="panel-body">
        <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>
          <div class="alert alert-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
        <?php endif; ?>
        <?php if (!empty($thongbao)): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($thongbao); ?></div>
        <?php endif; ?>

        <form method="post" action="/tangvanhai_ck/dangnhap.php">
          <div class="form-group">
            <label for="TenDN">Tên đăng nhập</label>
            <input type="text" id="TenDN" name="TenDN" class="form-control" value="<?php if (isset($_COOKIE['TenDN'])) echo htmlspecialchars($_COOKIE['TenDN']); ?>" required>
          </div>

          <div class="form-group">
            <label for="MatKhau">Mật khẩu</label>
            <input type="password" id="MatKhau" name="MatKhau" class="form-control" required>
          </div>

          <div class="checkbox">
            <label><input type="checkbox" name="remember" <?php if (isset($_COOKIE['TenDN'])) echo 'checked'; ?>> Nhớ thông tin đăng nhập</label>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>

        <div class="text-center" style="margin-top:15px;">
          <a href="/tangvanhai_ck/dangky.php">Đăng ký</a> &nbsp;•&nbsp; <a href="#">Quên mật khẩu?</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
