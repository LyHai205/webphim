<?php
session_start();
// Kiem tra dang nhap duoc thuc hien trong layout
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$pageTitle = 'Quản Lý Sách';

// Doc tham so tim kiem & phan trang
$q = trim($_GET['q'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 5; // so ban ghi moi trang
$offset = ($page - 1) * $limit;

// Bo sung dieu kien tim kiem
$where = '';
$params = [];
$types = '';
if ($q !== '') {
    $where = 'WHERE s.TenSach LIKE ?';
    $params[] = '%' . $q . '%';
    $types .= 's';
}

// Dem tong so sach
$sqlCount = "SELECT COUNT(*) AS total FROM sach s $where";
$stmtCount = mysqli_prepare($conn, $sqlCount);
if ($stmtCount && $types !== '') {
    mysqli_stmt_bind_param($stmtCount, $types, ...$params);
}
mysqli_stmt_execute($stmtCount);
$resCount = mysqli_stmt_get_result($stmtCount);
$total = 0;
if ($resCount) {
    $row = mysqli_fetch_assoc($resCount);
    $total = intval($row['total'] ?? 0);
}
mysqli_stmt_close($stmtCount);

$totalPages = max(1, (int)ceil($total / $limit));
if ($page > $totalPages) { $page = $totalPages; $offset = ($page - 1) * $limit; }

// Truy van danh sach sach + chu de + NXB
$sql = "SELECT s.MaSach, s.TenSach, s.AnhBia, s.NgayCapNhat, s.SoLuongBan, s.GiaBan,
               cd.TenChuDe, nxb.TenNXB
        FROM sach s
        LEFT JOIN chude cd ON s.MaCD = cd.MaCD
        LEFT JOIN nhaxuatban nxb ON s.MaNXB = nxb.MaNXB
        $where
        ORDER BY s.MaSach DESC
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    if ($q !== '') {
        $types2 = $types . 'ii';
        $params2 = array_merge($params, [ $limit, $offset ]);
        mysqli_stmt_bind_param($stmt, $types2, ...$params2);
    } else {
        mysqli_stmt_bind_param($stmt, 'ii', $limit, $offset);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = false;
}

ob_start();
?>
<div class="clearfix" style="margin-bottom:10px;">
    <a class="btn btn-primary" href="ThemSach.php"><span class="glyphicon glyphicon-plus"></span> Thêm mới</a>
    <form method="get" class="form-inline pull-right" style="margin:0;">
        <div class="input-group">
            <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nhập tên sách cần tìm...">
            <span class="input-group-btn">
                <button class="btn btn-default" type="submit"><span class="glyphicon glyphicon-search"></span> Tìm</button>
                <?php if ($q !== ''): ?>
                    <a class="btn btn-default" href="QuanLySach.php">Xóa lọc</a>
                <?php endif; ?>
            </span>
        </div>
    </form>
</div>

<h3 class="text-center">Quản Lý Sách</h3>

<div class="table-responsive">
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="width:36px;">#</th>
            <th>Tên sách</th>
            <th style="width:80px;" class="text-center">Ảnh bìa</th>
            <th style="width:120px;">Ngày cập nhật</th>
            <th style="width:90px;" class="text-right">Số lượng</th>
            <th style="width:120px;" class="text-right">Giá bán</th>
            <th style="width:140px;">Chủ đề</th>
            <th style="width:160px;">Nhà xuất bản</th>
            <th style="width:180px;" class="text-center">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stt = $offset + 1;
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $anh = $row['AnhBia'] ?? '';
                // Xac dinh duong dan anh tuong doi
                if ($anh === '') {
                    $img = 'https://via.placeholder.com/60x80?text=No+Img';
                } else if (strpos($anh, 'http') === 0) {
                    $img = $anh;
                } else if (strpos($anh, 'Images/') === 0) {
                    $img = '../' . $anh;
                } else if (strpos($anh, '/') !== false) {
                    $img = '../' . $anh;
                } else {
                    $img = '../Images/' . $anh;
                }
                ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo htmlspecialchars($row['TenSach'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-center">
                        <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="height:60px; width:auto;">
                    </td>
                    <td><?php echo htmlspecialchars($row['NgayCapNhat'] ?: '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-right"><?php echo number_format(intval($row['SoLuongBan'] ?: 0)); ?></td>
                    <td class="text-right"><?php echo number_format(floatval($row['GiaBan'] ?: 0), 0, ',', '.'); ?> VNĐ</td>
                    <td><?php echo htmlspecialchars($row['TenChuDe'] ?: '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['TenNXB'] ?: '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-center">
                        <a class="btn btn-xs btn-warning" href="SuaSach.php?id=<?php echo intval($row['MaSach']); ?>">Sửa</a>
                        <a class="btn btn-xs btn-info" href="../Chitietsach.php?id=<?php echo intval($row['MaSach']); ?>" target="_blank">Chi tiết</a>
                        <a class="btn btn-xs btn-danger" href="XoaSach.php?id=<?php echo intval($row['MaSach']); ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                    </td>
                </tr>
                <?php
            }
        }
        if (!$result || mysqli_num_rows($result) === 0) {
            echo '<tr><td colspan="9" class="text-center text-muted">Không có sách nào phù hợp.</td></tr>';
        }
        ?>
    </tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation" class="text-center">
    <ul class="pagination" style="margin:0;">
        <?php 
        $base = 'QuanLySach.php' . ($q !== '' ? ('?q=' . urlencode($q) . '&') : '?');
        $prev = max(1, $page - 1); $next = min($totalPages, $page + 1);
        ?>
        <li class="<?php echo $page == 1 ? 'disabled' : ''; ?>"><a href="<?php echo $base . 'page=' . $prev; ?>">&laquo;</a></li>
        <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);
        for ($i=$start; $i<=$end; $i++): ?>
            <li class="<?php echo $i == $page ? 'active' : ''; ?>"><a href="<?php echo $base . 'page=' . $i; ?>"><?php echo $i; ?></a></li>
        <?php endfor; ?>
        <li class="<?php echo $page == $totalPages ? 'disabled' : ''; ?>"><a href="<?php echo $base . 'page=' . $next; ?>">&raquo;</a></li>
    </ul>
</nav>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/LayouttangvanhaiAdmin.php';
