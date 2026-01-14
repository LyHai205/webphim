<?php
session_start();
// Kiem tra dang nhap duoc thuc hien trong layout
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$pageTitle = 'Quản Lý Đơn Hàng';

// Doc tham so tim kiem & phan trang
$q = trim($_GET['q'] ?? '');
$filter_status = trim($_GET['status'] ?? ''); // 0=chua giao, 1=da giao
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10; // so ban ghi moi trang
$offset = ($page - 1) * $limit;

// Bo sung dieu kien tim kiem
$where = '1=1';
$params = [];
$types = '';

if ($q !== '') {
    $where .= ' AND (kh.HoTen LIKE ? OR kh.Email LIKE ? OR dh.MaDonHang = ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
    $params[] = intval($q) > 0 ? intval($q) : -1;
    $types .= 'ssi';
}

if ($filter_status !== '') {
    $where .= ' AND dh.TinhTrangGiaoHang = ?';
    $params[] = intval($filter_status);
    $types .= 'i';
}

// Dem tong so don hang
$sqlCount = "SELECT COUNT(*) AS total FROM dondathang dh 
             INNER JOIN khachhang kh ON dh.MaKH = kh.MaKH 
             WHERE $where";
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

// Truy van danh sach don hang
$sql = "SELECT dh.MaDonHang, dh.NgayDat, dh.NgayGiao, dh.DaThanhToan, dh.TinhTrangGiaoHang,
               kh.MaKH, kh.HoTen, kh.Email, kh.DienThoai, kh.DiaChi,
               SUM(ctdh.SoLuong) AS TongSoLuong, SUM(ctdh.SoLuong * ctdh.DonGia) AS TongTien
        FROM dondathang dh
        INNER JOIN khachhang kh ON dh.MaKH = kh.MaKH
        LEFT JOIN chitietdathang ctdh ON dh.MaDonHang = ctdh.MaDonHang
        WHERE $where
        GROUP BY dh.MaDonHang, dh.NgayDat, dh.NgayGiao, dh.DaThanhToan, dh.TinhTrangGiaoHang,
                 kh.MaKH, kh.HoTen, kh.Email, kh.DienThoai, kh.DiaChi
        ORDER BY dh.MaDonHang DESC
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    if ($types !== '') {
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

// Xu ly cap nhat trang thai
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $order_id = intval($_POST['order_id'] ?? 0);
    $value = intval($_POST['value'] ?? 0);
    
    if ($action === 'update_payment' && $order_id > 0) {
        $sqlUpdate = "UPDATE dondathang SET DaThanhToan = ? WHERE MaDonHang = ?";
        $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
        if ($stmtUpdate) {
            mysqli_stmt_bind_param($stmtUpdate, 'ii', $value, $order_id);
            mysqli_stmt_execute($stmtUpdate);
            mysqli_stmt_close($stmtUpdate);
        }
    } elseif ($action === 'update_shipping' && $order_id > 0) {
        $sqlUpdate = "UPDATE dondathang SET TinhTrangGiaoHang = ?, NgayGiao = NOW() WHERE MaDonHang = ?";
        $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
        if ($stmtUpdate) {
            mysqli_stmt_bind_param($stmtUpdate, 'ii', $value, $order_id);
            mysqli_stmt_execute($stmtUpdate);
            mysqli_stmt_close($stmtUpdate);
        }
    }
    
    // Quay lai trang hien tai
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit();
}

ob_start();
?>
<div class="clearfix" style="margin-bottom:10px;">
    <form method="get" class="form-inline pull-left" style="margin:0; margin-right: 10px;">
        <div class="btn-group" role="group">
            <a class="btn btn-default <?php echo $filter_status === '' ? 'active' : ''; ?>" href="QuanLyDonHang.php<?php echo $q !== '' ? '?q=' . urlencode($q) : ''; ?>">Tất cả</a>
            <a class="btn btn-default <?php echo $filter_status === '0' ? 'active' : ''; ?>" href="QuanLyDonHang.php?status=0<?php echo $q !== '' ? '&q=' . urlencode($q) : ''; ?>">Chưa giao</a>
            <a class="btn btn-default <?php echo $filter_status === '1' ? 'active' : ''; ?>" href="QuanLyDonHang.php?status=1<?php echo $q !== '' ? '&q=' . urlencode($q) : ''; ?>">Đã giao</a>
        </div>
    </form>
    
    <form method="get" class="form-inline pull-right" style="margin:0;">
        <div class="input-group">
            <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Tìm theo mã đơn, tên, email...">
            <span class="input-group-btn">
                <button class="btn btn-default" type="submit"><span class="glyphicon glyphicon-search"></span> Tìm</button>
                <?php if ($q !== '' || $filter_status !== ''): ?>
                    <a class="btn btn-default" href="QuanLyDonHang.php">Xóa lọc</a>
                <?php endif; ?>
            </span>
        </div>
    </form>
</div>

<h3 class="text-center">Quản Lý Đơn Hàng</h3>

<div class="table-responsive">
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="width:50px;">#</th>
            <th style="width:80px;">Mã đơn</th>
            <th>Khách hàng</th>
            <th style="width:130px;">Ngày đặt</th>
            <th style="width:120px;" class="text-right">Tổng tiền</th>
            <th style="width:150px;">Thanh toán</th>
            <th style="width:150px;">Giao hàng</th>
            <th style="width:200px;" class="text-center">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stt = $offset + 1;
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $payment_status = intval($row['DaThanhToan'] ?? 0);
                $shipping_status = intval($row['TinhTrangGiaoHang'] ?? 0);
                $total_amount = floatval($row['TongTien'] ?? 0);
                $order_id = intval($row['MaDonHang']);
                ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><strong>#<?php echo $order_id; ?></strong></td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['HoTen'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                        <small><?php echo htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($row['NgayDat'] ?: '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-right"><strong><?php echo number_format($total_amount, 0, ',', '.'); ?> VNĐ</strong></td>
                    <td>
                        <form method="post" style="display:inline; margin:0;">
                            <input type="hidden" name="action" value="update_payment">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <select name="value" class="form-control input-sm" onchange="this.form.submit();">
                                <option value="0" <?php echo $payment_status == 0 ? 'selected' : ''; ?>>Chưa TT</option>
                                <option value="1" <?php echo $payment_status == 1 ? 'selected' : ''; ?>>Đã TT</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="post" style="display:inline; margin:0;">
                            <input type="hidden" name="action" value="update_shipping">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <select name="value" class="form-control input-sm" onchange="this.form.submit();">
                                <option value="0" <?php echo $shipping_status == 0 ? 'selected' : ''; ?>>Chưa giao</option>
                                <option value="1" <?php echo $shipping_status == 1 ? 'selected' : ''; ?>>Đã giao</option>
                            </select>
                        </form>
                    </td>
                    <td class="text-center">
                        <a class="btn btn-xs btn-info" href="ChiTietDonHang.php?id=<?php echo $order_id; ?>">Chi tiết</a>
                        <a class="btn btn-xs btn-warning" href="XuatHoaDon.php?id=<?php echo $order_id; ?>" target="_blank">Hóa đơn</a>
                        <a class="btn btn-xs btn-danger" href="XoaDonHang.php?id=<?php echo $order_id; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa đơn hàng này?');">Xóa</a>
                    </td>
                </tr>
                <?php
            }
        }
        if (!$result || mysqli_num_rows($result) === 0) {
            echo '<tr><td colspan="8" class="text-center text-muted">Không có đơn hàng nào phù hợp.</td></tr>';
        }
        ?>
    </tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation" class="text-center">
    <ul class="pagination" style="margin:0;">
        <?php 
        $base = 'QuanLyDonHang.php?';
        if ($q !== '') $base .= 'q=' . urlencode($q) . '&';
        if ($filter_status !== '') $base .= 'status=' . urlencode($filter_status) . '&';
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
?>
