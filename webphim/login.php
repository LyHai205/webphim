<?php
session_start();
include 'includes/connect.php';

$error = '';
$username = '';

if (!isset($conn) || !$conn) {
    die("Lỗi: Không kết nối được database.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {

        $sql = "SELECT id, names, email, password, role_id 
                FROM users 
                WHERE names = ? 
                LIMIT 1";

        if ($stmt = mysqli_prepare($conn, $sql)) {

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 1) {

                $row = mysqli_fetch_assoc($result);

                if (password_verify($password, $row['password'])) {

                    // Tăng bảo mật session
                    session_regenerate_id(true);

                    // Lưu session
                    $_SESSION['user_id']  = (int)$row['id'];
                    $_SESSION['username'] = $row['names'];
                    $_SESSION['role_id']  = (int)$row['role_id'];

                    // PHÂN QUYỀN THEO ROLE
                    switch ($_SESSION['role_id']) {
                        case 1: // ADMIN
                            header("Location: admin/index.php");
                            break;

                        case 3: // MANAGER
                            header("Location: manager/index.php");
                            break;

                        case 2: // USER
                            header("Location: index.php");
                            break;

                        default:
                            // Trường hợp role không hợp lệ
                            session_destroy();
                            $error = "Tài khoản không có quyền truy cập.";
                            break;
                    }

                    exit();

                } else {
                    $error = "Sai mật khẩu.";
                }

            } else {
                $error = "Tài khoản không tồn tại.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Lỗi hệ thống (SQL).";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập | Premium Cinema</title>
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    
</head>
<body>

    <div class="main-wrapper">
        <div class="side-image">
            <div class="side-content">
                <h1>WELCOME<br>BACK</h1>
                <p style="color: #cbd5e1;">Đăng nhập để tiếp tục trải nghiệm phim hay.</p>
            </div>
        </div>

        <div class="form-section">
            <h2>Đăng nhập</h2>
            <p>Vui lòng nhập thông tin tài khoản.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.2); border: none; color: #fca5a5; font-size: 13px;">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" novalidate>
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" value="<?= htmlspecialchars($username); ?>" required>
                    <i class="fas fa-user"></i>
                </div>

                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                    <i class="fas fa-lock"></i>
                </div>

                <button type="submit" class="btn-login w-100">ĐĂNG NHẬP</button>
            </form>

            <div class="footer-links">
                Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
                <br><br>
                <a href="forgot_password.php" style="opacity: 0.7; font-weight: 400; font-size: 12px;">Quên mật khẩu?</a>
            </div>
        </div>
    </div>

</body>
</html>
