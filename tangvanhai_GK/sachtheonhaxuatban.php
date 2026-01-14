<?php
session_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

// Lấy ID nhà xuất bản từ URL
$MaNXB = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($MaNXB <= 0) {
    header('Location: index.php');
    exit();
}

// Lấy tên nhà xuất bản
$sql_nxb = "SELECT TenNXB FROM nhaxuatban WHERE MaNXB = ?";
$stmt = mysqli_prepare($conn, $sql_nxb);
mysqli_stmt_bind_param($stmt, 'i', $MaNXB);
mysqli_stmt_execute($stmt);
$result_nxb = mysqli_stmt_get_result($stmt);
$nxb = mysqli_fetch_assoc($result_nxb);

if (!$nxb) {
    header('Location: index.php');
    exit();
}

$tenNXB = $nxb['TenNXB'];
$title = "Sách theo nhà xuất bản: " . $tenNXB;

// Phân trang
$limit = 9; // Số sách trên mỗi trang
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Đếm tổng số sách
$sql_count = "SELECT COUNT(*) as total FROM sach WHERE MaNXB = ?";
$stmt_count = mysqli_prepare($conn, $sql_count);
mysqli_stmt_bind_param($stmt_count, 'i', $MaNXB);
mysqli_stmt_execute($stmt_count);
$result_count = mysqli_stmt_get_result($stmt_count);
$row_count = mysqli_fetch_assoc($result_count);
$total = $row_count['total'];
$totalPages = ceil($total / $limit);

// Lấy danh sách sách
$sql = "SELECT MaSach, TenSach, AnhBia, GiaBan FROM sach WHERE MaNXB = ? ORDER BY NgayCapNhat DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'iii', $MaNXB, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

ob_start();
?>

<h2 class="text-center">SÁCH CỦA NHÀ XUẤT BẢN: <?php echo strtoupper(htmlspecialchars($tenNXB)); ?></h2>
<hr>

<?php if ($total == 0): ?>
    <div class="alert alert-warning">
        <strong>Không có sách nào của nhà xuất bản này.</strong>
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
                <li><a href="?id=<?php echo $MaNXB; ?>&page=<?php echo ($page - 1); ?>">«</a></li>
            <?php endif; ?>
            
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="<?php echo ($p == $page) ? 'active' : ''; ?>">
                    <a href="?id=<?php echo $MaNXB; ?>&page=<?php echo $p; ?>"><?php echo $p; ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <li><a href="?id=<?php echo $MaNXB; ?>&page=<?php echo ($page + 1); ?>">»</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
