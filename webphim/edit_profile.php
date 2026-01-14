<?php
$title = "Chỉnh sửa thông tin cá nhân";
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'includes/connect.php';

$user_id = $_SESSION['user_id'];

/* ======================
   LẤY THÔNG TIN USER
====================== */
$sql = "SELECT names, email, phone FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$error = '';
$success = '';

/* ======================
   CẬP NHẬT
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $names = trim($_POST['names']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($names === '' || $email === '') {
        $error = "❌ Họ tên và Email không được để trống";
    } else {
        $sql = "UPDATE users 
                SET names = ?, email = ?, phone = ?
                WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $names, $email, $phone, $user_id);
        mysqli_stmt_execute($stmt);

        $success = "✅ Cập nhật thông tin thành công!";
    }
}
?>



<div class="col-md-8">
    <div class="row justify-content-center">
        <div class="col-md-8 profile-wrapper">

            <h2>✏️ Chỉnh sửa thông tin cá nhân</h2>

            <div class="profile-card">

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input type="text"
                               name="names"
                               class="form-control"
                               value="<?= htmlspecialchars($user['names']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($user['email']) ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">
                            💾 Lưu thay đổi
                        </button>

                        <a href="profile.php" class="btn btn-secondary ms-2">
                            ⬅ Quay lại
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'includes/layout.php';

