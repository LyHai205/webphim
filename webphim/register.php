<?php
session_start();
require 'includes/connect.php'; // connect.php phải khởi tạo $conn (mysqli)

// KHỞI TẠO BIẾN ĐỂ TRÁNH "Undefined variable"
$error = '';
$username = '';
$email = '';

// Kiểm tra connect
if (!isset($conn) || !$conn) {
    die("Lỗi: Không kết nối được database. Kiểm tra file connect.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu an toàn (tránh "undefined index")
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Vai trò mặc định (nếu schema của anh dùng role_id)
    $default_role_id = 2;

    // Kiểm tra rỗng
    if ($username === '' || $email === '' || $password === '') {
        $error = "Vui lòng điền đầy đủ thông tin.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } elseif (strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự.";
    } else {
        // HASH mật khẩu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 1) Kiểm tra username hoặc email đã tồn tại chưa (dùng prepared statement)
        $check_sql = "SELECT id FROM users WHERE names = ? OR email = ? LIMIT 1";
        if ($stmt = mysqli_prepare($conn, $check_sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $username, $email);
            if (!mysqli_stmt_execute($stmt)) {
                // Lỗi khi thực thi câu truy vấn kiểm tra
                $error = "Lỗi truy vấn kiểm tra: " . mysqli_stmt_error($stmt);
            } else {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $error = "Tên đăng nhập hoặc email đã tồn tại. Vui lòng chọn tên khác hoặc đăng nhập.";
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Lỗi chuẩn bị truy vấn kiểm tra: " . mysqli_error($conn);
        }

        // 2) Nếu chưa có lỗi, thực hiện INSERT (dùng prepared statement)
        if ($error === '') {
            $insert_sql = "INSERT INTO users (names, email, password, role_id) VALUES (?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($conn, $insert_sql)) {
                mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $hashed_password, $default_role_id);
                if (mysqli_stmt_execute($stmt)) {
                    // Thành công -> chuyển hướng sang login
                    echo "<script> window.location.href='login.php';</script>";
                    exit();
                } else {
                    // Nếu lỗi duplicate key (nếu có constraint unique trên email/names) thì xử lý
                    $sql_err = mysqli_stmt_error($stmt);
                    $error = "Lỗi đăng ký: " . $sql_err;
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = "Lỗi chuẩn bị truy vấn INSERT: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Sign Up | Movie Cinema</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    
</head>
<body>

    <div class="main-wrapper">
        <div class="side-image">
            <div class="side-content">
                <h1>OFFICIAL<br>CINEMA</h1>
                <p style="color: #94a3b8; font-weight: 500;">Thế giới điện ảnh trong tầm tay bạn.</p>
            </div>
        </div>

        <div class="form-section">
            <h2>Đăng ký</h2>
            <p>Bắt đầu hành trình xem phim không giới hạn.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.2); border: none; color: #fca5a5; font-size: 13px; border-radius: 10px;">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" novalidate>
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Tên tài khoản" value="<?= htmlspecialchars($username); ?>" required>
                    <i class="far fa-user"></i>
                </div>

                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Địa chỉ Email" value="<?= htmlspecialchars($email); ?>" required>
                    <i class="far fa-envelope"></i>
                </div>

                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu bảo mật" required>
                    <i class="far fa-lock"></i>
                </div>

                <button type="submit" class="btn-register w-100">
                    TIẾP TỤC <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>

            <div class="footer-links">
                Bạn đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
            </div>
        </div>
    </div>

</body>
</html>
