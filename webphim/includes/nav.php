<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
// Ensure database connection when nav is included from pages
if (empty($conn)) {
    $connectPath = __DIR__ . '/connect.php';
    if (file_exists($connectPath)) {
        include $connectPath;
    }
}

?>



<?php
$sql = "SELECT id, name FROM genres ORDER BY name ASC";
$result = mysqli_query($conn, $sql);

$genres = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $genres[] = $row;
    }
}
?>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="index.php" style="font-size: 26px; font-weight: 700;">
            BETU CINEMA
        </a>

        <!-- Toggle khi mobile -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item active">
                    <a class="nav-link" href="/webphim/index.php">Trang chủ</a>
                </li>
 <?php if (!empty($_SESSION['role_id']) && $_SESSION['role_id'] === 1): ?>
    <li class="nav-item">
        <a class="nav-link text-warning font-weight-bold" href="admin/index.php">
            Quản trị
        </a>
    </li>
<?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="allmovie.php">Tất cả phim</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="lichchieu.php">Lịch chiếu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ve/vecuatoi.php">Vé của tôi</a>
                </li>
                <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="genreDropdown" role="button">
        Thể loại
    </a>

<div class="dropdown-menu mega-menu">
    <div class="mega-grid">
        <?php foreach ($genres as $g): ?>
            <a class="mega-item" href="phimtheotheloai.php?id=<?= $g['id']; ?>">
                <?= htmlspecialchars($g['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

</li>

                <li class="nav-item">
                    <a class="nav-link" href="html/profile.html">Liên hệ</a>
                </li>

            </ul>
<form class="form-inline my-2 my-lg-0 ml-lg-4 search-form" action="search.php" method="GET">
    <div class="search-box">
        <input 
            class="search-input"
            type="search"
            name="q"
            placeholder="Tìm phim: "
            required
        >
        <button class="search-btn" type="submit">➜</button>
    </div>
</form>

        </div>

        <!-- Khu vực bên phải: Đăng nhập / Đăng ký / Xin chào / Đăng xuất -->
        <ul class="navbar-nav ml-auto">

            <?php if (!isset($_SESSION['user_id'])): ?>
               <li class="nav-item">
                    <a class="nav-link" href="register.php">Đăng ký</a>
                </li>
                <!-- Chưa đăng nhập -->
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Đăng nhập</a>
                </li>
                
            <?php else: ?>
                <!-- Đã đăng nhập -->
                <li class="nav-item dropdown user-dropdown">
    <a class="nav-link dropdown-toggle user-name" href="#">
        Chào, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
    </a>

    <div class="dropdown-menu dropdown-menu-end user-menu">
        <div class="px-3 py-2 text-center">
            <div class="fw-bold text-info">
                <?= htmlspecialchars($_SESSION['username']) ?>
            </div>
            <?php if (!empty($_SESSION['email'])): ?>
                <div class="small text-muted">
                    <?= htmlspecialchars($_SESSION['email']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item" href="/webphim/profile.php">
            👤 Thông tin cá nhân
        </a>

        <a class="dropdown-item" href="../webphim/recommend/edit_profile.php">
            ✏️ Chỉnh sửa tài khoản
        </a>
        <a class="dropdown-item" href="../webphim/recommend/recommend_movie.php">
            Gợi ý phim
        </a>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item text-warning" href="logout.php">
            🚪 Đăng xuất
        </a>
    </div>
</li>
            <?php endif; ?>

        </ul>

    </div>
</nav>

