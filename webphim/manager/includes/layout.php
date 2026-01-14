<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'auth_manager.php';

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Manager Panel</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<!-- CSS RIÊNG -->
<link rel="stylesheet" href="/webphim/css/admin.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>

<body>

<!-- HEADER -->
<div class="manager-header">
    <a href="index.php" class="brand">🎬 MANAGER PANEL</a>
    <div>
       Xin chào, <b><?= $_SESSION['username'] ?? 'Manager' ?></b> |
       <a href="/webphim/logout.php" class="btn btn-outline-light">
    Đăng xuất
</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="manager-sidebar">
    <a href="index.php" class="<?= $currentPage=='index.php'?'active':'' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="movies.php" class="<?= $currentPage=='movies.php'?'active':'' ?>">
        <i class="bi bi-credit-card"></i> Chỉnh sửa phim
    </a>

    <a href="tickets.php" class="<?= $currentPage=='tickets.php'?'active':'' ?>">
        <i class="bi bi-ticket-perforated"></i> Vé đã bán
    </a>

    <hr class="mx-3">

    <a href="revenue_day.php" class="<?= $currentPage=='revenue_day.php'?'active':'' ?>">
        <i class="bi bi-bar-chart"></i> Doanh thu ngày
    </a>

    <a href="revenue_year.php" class="<?= $currentPage=='revenue_year.php'?'active':'' ?>">
        <i class="bi bi-graph-up-arrow"></i> Doanh thu năm
    </a>
</div>

<!-- CONTENT -->
<div class="manager-content">
    <div class="content-box">
        <?= $content ?? '' ?>
    </div>
</div>

</body>
</html>

