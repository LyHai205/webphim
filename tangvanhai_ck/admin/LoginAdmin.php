<?php
session_start();

// Nếu đã đăng nhập thì chuyển thẳng vào trang quản trị
if (isset($_SESSION['admin'])) {
    header('Location: tangvanhaiAdmin.php');
    exit();
}

require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

function GetMD5($str) {
    return md5($str);
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['TenDN'] ?? '');
    $password = $_POST['MatKhau'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Vui lòng nhập đầy đủ Tên đăng nhập và Mật khẩu';
    } else {
        $hash = GetMD5($password);
        $sql = 'SELECT MaAd, HoTen, DienThoai, TenDN, MatKhau, Quyen FROM Admin WHERE TenDN = ? AND MatKhau = ? LIMIT 1';
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && $row = mysqli_fetch_assoc($result)) {
                $_SESSION['admin'] = [
                    'id' => $row['MaAd'],
                    'name' => $row['HoTen'],
                    'username' => $row['TenDN'],
                    'phone' => $row['DienThoai'],
                    'role' => $row['Quyen'],
                ];
                header('Location: tangvanhaiAdmin.php');
                exit();
            } else {
                $err = 'Tên đăng nhập hoặc mật khẩu không đúng';
            }
            mysqli_stmt_close($stmt);
        } else {
            $err = 'Không thể thực hiện đăng nhập. Vui lòng thử lại.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body style="background: #f5f5f5;">
<div class="container" style="max-width: 420px; margin-top: 80px;">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title" style="text-align: center;">Đăng nhập Admin</h3>
        </div>
        <div class="panel-body">
            <?php if ($err !== ''): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($err); ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="TenDN">Tên đăng nhập</label>
                    <input type="text" class="form-control" name="TenDN" id="TenDN" required>
                </div>
                <div class="form-group">
                    <label for="MatKhau">Mật khẩu</label>
                    <input type="password" class="form-control" name="MatKhau" id="MatKhau" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
