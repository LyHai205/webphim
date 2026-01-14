<?php
require_once '../includes/auth_admin.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</head>

<body>

<!-- HEADER -->
<div class="admin-header">
    <div class="d-flex align-items-center">
        <div class="toggle-btn" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </div>
        <a href="index.php" class="brand">TRANG QUẢN TRỊ</a>
    </div>

    <div>
        Xin chào, <b><?= $_SESSION['admin']['HoTen'] ?? 'Admin' ?></b> |
             <a href="/webphim/logout.php" class="btn btn-outline-light">
    Đăng xuất
</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="admin-sidebar" id="sidebar">
    <a href="index.php" class="<?= $currentPage=='index.php'?'active':'' ?>">
        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>
    <a href="genres.php" class="<?= $currentPage=='genres.php'?'active':'' ?>">
        <i class="bi bi-tags"></i><span>Thể loại</span>
    </a>
    <a href="slider.php" class="<?= $currentPage=='slider.php'?'active':'' ?>">
        <i class="bi bi-images"></i><span>Slider</span>
    </a>
    <a href="movies.php" class="<?= $currentPage=='movies.php'?'active':'' ?>">
        <i class="bi bi-film"></i><span>Phim</span>
    </a>
    <a href="quanlysuatchieu.php" class="<?= $currentPage=='quanlysuatchieu.php'?'active':'' ?>">
    <i class="bi bi-calendar-event"></i>
    <span>Suất chiếu</span>
</a>

</div>

<!-- CONTENT -->
<div class="admin-content" id="content">
    <div class="content-box">
        <?= $content ?? '' ?>
    </div>
</div>

<script>
document.getElementById('toggleSidebar').onclick = function () {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.getElementById('content').classList.toggle('expanded');
};
</script>

</body>
</html>

