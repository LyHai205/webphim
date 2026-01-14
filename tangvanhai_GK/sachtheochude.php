<?php
session_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

// Lấy ID chủ đề từ URL
$MaCD = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($MaCD <= 0) {
    header('Location: Index.php');
    exit();
}

// Lấy tên chủ đề
$sql_chude = "SELECT TenChuDe FROM chude WHERE MaCD = ?";
$stmt = mysqli_prepare($conn, $sql_chude);
mysqli_stmt_bind_param($stmt, 'i', $MaCD);
mysqli_stmt_execute($stmt);
$result_chude = mysqli_stmt_get_result($stmt);
$chude = mysqli_fetch_assoc($result_chude);

if (!$chude) {
    header('Location: Index.php');
    exit();
}

$tenChuDe = $chude['TenChuDe'];
$title = "Sách theo chủ đề: " . $tenChuDe;

// Phân trang
$limit = 9; // Số sách trên mỗi trang
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Đếm tổng số sách
$sql_count = "SELECT COUNT(*) as total FROM sach WHERE MaCD = ?";
$stmt_count = mysqli_prepare($conn, $sql_count);
mysqli_stmt_bind_param($stmt_count, 'i', $MaCD);
mysqli_stmt_execute($stmt_count);
$result_count = mysqli_stmt_get_result($stmt_count);
$row_count = mysqli_fetch_assoc($result_count);
$total = $row_count['total'];
$totalPages = ceil($total / $limit);

// Lấy danh sách sách
$sql = "SELECT MaSach, TenSach, AnhBia, GiaBan FROM sach WHERE MaCD = ? ORDER BY NgayCapNhat DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'iii', $MaCD, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

ob_start();
?>

<h2 class="text-center">SÁCH THEO CHỦ ĐỀ: <?php echo strtoupper(htmlspecialchars($tenChuDe)); ?></h2>
<hr>

<?php if ($total == 0): ?>
    <div class="alert alert-warning">
        <strong>Không có sách nào trong chủ đề này.</strong>
    </div>
<?php else: ?>
    <div class="row text-center">
    <?php
    $i = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $i++;
    ?>
        <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 <?php if ($i % 3 == 0) echo 'hidden-xs'; ?>">
            <div class="thumbnail">
                <a href="Chitietsach.php?id=<?php echo $row['MaSach']; ?>">
                    <img src="Images/<?php echo htmlspecialchars($row['AnhBia']); ?>" 
                         alt="<?php echo htmlspecialchars($row['TenSach']); ?>"
                         class="img-responsive img-rounded imgbook"
                         style="width:100%; height:300px; object-fit:cover;">
                </a>

                <div class="caption">
                    <h4 style="min-height:70px;">
                        <a href="Chitietsach.php?id=<?php echo $row['MaSach']; ?>">
                            <?php echo htmlspecialchars($row['TenSach']); ?>
                        </a>
                    </h4>
                    <p><strong>Giá: <?php echo number_format($row['GiaBan'], 0, ',', '.'); ?> VNĐ</strong></p>
                    <p>
                        <a href="ThemVaoGioHang.php?id=<?php echo $row['MaSach']; ?>&url=<?php 
                            echo urlencode($_SERVER['REQUEST_URI']);
                        ?>" class="btn btn-primary">
                            <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Thêm vào giỏ
                        </a>
                    </p>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <nav class="text-center">
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li>
                    <a href="sachtheochude.php?id=<?php echo $MaCD; ?>&page=<?php echo ($page - 1); ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li <?php if ($i == $page) echo 'class="active"'; ?>>
                    <a href="sachtheochude.php?id=<?php echo $MaCD; ?>&page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li>
                    <a href="sachtheochude.php?id=<?php echo $MaCD; ?>&page=<?php echo ($page + 1); ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
