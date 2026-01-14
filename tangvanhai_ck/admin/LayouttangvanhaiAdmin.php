<?php
// Only start session if not already started to avoid warnings
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

if (!isset($_SESSION['admin'])) {
	header('Location: LoginAdmin.php');
	exit();
}

$adminName = '';
if (is_array($_SESSION['admin'])) {
	$adminName = $_SESSION['admin']['name'] ?? $_SESSION['admin']['username'] ?? 'Admin';
} else {
	$adminName = $_SESSION['admin'];
}

$pageTitle = $pageTitle ?? 'Trang quản trị';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($pageTitle); ?></title>
	<link rel="stylesheet" href="../css/bootstrap.css">
	<script src="../ckeditor/ckeditor.js"></script>
	<style>
		body { padding-top: 60px; }
		.admin-footer { padding: 16px 0; border-top: 1px solid #e0e0e0; margin-top: 24px; font-size: 13px; color: #666; }
		.nav-spacer { flex: 1 1 auto; }
		.content-area { background: #fff; border: 1px solid #e0e0e0; border-radius: 4px; padding: 20px; min-height: 480px; }
	</style>
</head>
<body>
	<nav class="navbar navbar-inverse navbar-fixed-top">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="tangvanhaiAdmin.php">Tăng Văn Hải Admin</a>
			</div>
			<ul class="nav navbar-nav">
				<li><a href="tangvanhaiAdmin.php">Trang chủ</a></li>
				<li><a href="QuanLySach.php">Quản lý sách</a></li>
				<li><a href="QuanLy_ChuDe.php">Quản lý chủ đề</a></li>
				<li><a href="QuanLyDonHang.php">Quản lý đơn hàng</a></li>
			</ul>
			<div class="navbar-right" style="padding-right: 12px; display: flex; align-items: center;">
				<span class="navbar-text" style="color: #fff; margin-right: 12px;">Xin chào, <?php echo htmlspecialchars($adminName); ?></span>
				<a class="btn btn-default navbar-btn" href="../logout.php">Logout</a>
			</div>
		</div>
	</nav>

	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="content-area">
					<?php
					if (isset($contentView) && file_exists($contentView)) {
						include $contentView; // Trang con truyen vao duong dan view
					} elseif (isset($content)) {
						echo $content; // Trang con co the truyen HTML da render
					} else {
						echo '<p>Chọn chức năng quản trị từ menu.</p>';
					}
					?>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<footer class="admin-footer text-center">
					<div>Sinh vien: Tăng Văn Hải - Ma SV: D23C02A3340 - Lop: D23C02A</div>
				</footer>
			</div>
		</div>
	</div>
</body>
</html>
