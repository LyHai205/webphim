<?php
session_start();
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$pageTitle = 'Trang Chủ Admin';

// Thống kê đơn hàng
$sqlDHCount = "SELECT 
                COUNT(*) AS TongDon,
                SUM(CASE WHEN DaThanhToan = 1 THEN 1 ELSE 0 END) AS DaThanhToan,
                SUM(CASE WHEN TinhTrangGiaoHang = 1 THEN 1 ELSE 0 END) AS DaGiao,
                SUM(CASE WHEN DaThanhToan = 0 THEN 1 ELSE 0 END) AS ChuaThanhToan,
                SUM(CASE WHEN TinhTrangGiaoHang = 0 THEN 1 ELSE 0 END) AS ChuaGiao
               FROM dondathang";
$resultDH = mysqli_query($conn, $sqlDHCount);
$statsOrder = mysqli_fetch_assoc($resultDH);

// Thống kê sách
$sqlSachCount = "SELECT COUNT(*) AS TongSach, SUM(SoLuongBan) AS TongBan FROM sach";
$resultSach = mysqli_query($conn, $sqlSachCount);
$statsSach = mysqli_fetch_assoc($resultSach);

// Thống kê khách hàng
$sqlKHCount = "SELECT COUNT(*) AS TongKH FROM khachhang";
$resultKH = mysqli_query($conn, $sqlKHCount);
$statsKH = mysqli_fetch_assoc($resultKH);

// Doanh thu
$sqlRevenue = "SELECT SUM(ctdh.SoLuong * ctdh.DonGia) AS TongDoanhThu,
                      SUM(CASE WHEN dh.DaThanhToan = 1 THEN ctdh.SoLuong * ctdh.DonGia ELSE 0 END) AS DoanhThuThanhToan
               FROM chitietdathang ctdh
               INNER JOIN dondathang dh ON ctdh.MaDonHang = dh.MaDonHang";
$resultRevenue = mysqli_query($conn, $sqlRevenue);
$statsRevenue = mysqli_fetch_assoc($resultRevenue);

// Đơn hàng gần đây
$sqlRecentOrders = "SELECT dh.MaDonHang, dh.NgayDat, dh.DaThanhToan, dh.TinhTrangGiaoHang,
                           kh.HoTen, kh.Email,
                           SUM(ctdh.SoLuong * ctdh.DonGia) AS TongTien
                    FROM dondathang dh
                    INNER JOIN khachhang kh ON dh.MaKH = kh.MaKH
                    LEFT JOIN chitietdathang ctdh ON dh.MaDonHang = ctdh.MaDonHang
                    GROUP BY dh.MaDonHang, dh.NgayDat, dh.DaThanhToan, dh.TinhTrangGiaoHang, kh.HoTen, kh.Email
                    ORDER BY dh.MaDonHang DESC
                    LIMIT 10";
$resultRecentOrders = mysqli_query($conn, $sqlRecentOrders);

ob_start();
?>

<h2>Bảng Điều Khiển Admin</h2>
<hr>

<div class="row">
    <div class="col-md-3">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Tổng Đơn Hàng</h3>
            </div>
            <div class="panel-body text-center">
                <h1 style="margin:0; color:#0275d8;"><?php echo intval($statsOrder['TongDon'] ?? 0); ?></h1>
                <p style="margin:5px 0 0 0;">Đơn hàng</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title">Đã Thanh Toán</h3>
            </div>
            <div class="panel-body text-center">
                <h1 style="margin:0; color:#5cb85c;"><?php echo intval($statsOrder['DaThanhToan'] ?? 0); ?></h1>
                <p style="margin:5px 0 0 0;">Đơn hàng</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">Đã Giao Hàng</h3>
            </div>
            <div class="panel-body text-center">
                <h1 style="margin:0; color:#5bc0de;"><?php echo intval($statsOrder['DaGiao'] ?? 0); ?></h1>
                <p style="margin:5px 0 0 0;">Đơn hàng</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-warning">
            <div class="panel-heading">
                <h3 class="panel-title">Chưa Giao</h3>
            </div>
            <div class="panel-body text-center">
                <h1 style="margin:0; color:#f0ad4e;"><?php echo intval($statsOrder['ChuaGiao'] ?? 0); ?></h1>
                <p style="margin:5px 0 0 0;">Đơn hàng</p>
            </div>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 20px;">
    <div class="col-md-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Tổng Sách</h3>
            </div>
            <div class="panel-body text-center">
                <h2 style="margin:0; color:#333;"><?php echo intval($statsSach['TongSach'] ?? 0); ?></h2>
                <p style="margin:5px 0 0 0;">Cuốn sách</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Tổng Khách Hàng</h3>
            </div>
            <div class="panel-body text-center">
                <h2 style="margin:0; color:#333;"><?php echo intval($statsKH['TongKH'] ?? 0); ?></h2>
                <p style="margin:5px 0 0 0;">Khách hàng</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Tổng Doanh Thu</h3>
            </div>
            <div class="panel-body text-center">
                <h3 style="margin:0; color:#333;"><?php echo number_format(floatval($statsRevenue['TongDoanhThu'] ?? 0), 0, ',', '.'); ?> VNĐ</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Doanh Thu Thanh Toán</h3>
            </div>
            <div class="panel-body text-center">
                <h3 style="margin:0; color:#5cb85c;"><?php echo number_format(floatval($statsRevenue['DoanhThuThanhToan'] ?? 0), 0, ',', '.'); ?> VNĐ</h3>
            </div>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 20px;">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <span class="glyphicon glyphicon-list"></span> 10 Đơn Hàng Gần Đây
                    <a href="QuanLyDonHang.php" class="btn btn-sm btn-default pull-right" style="margin-top:-3px;">Xem tất cả</a>
                </h3>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" style="margin-bottom:0;">
                    <thead>
                        <tr>
                            <th style="width:70px;">Mã đơn</th>
                            <th>Khách hàng</th>
                            <th style="width:130px;">Ngày đặt</th>
                            <th style="width:100px;" class="text-right">Tổng tiền</th>
                            <th style="width:90px;">Thanh toán</th>
                            <th style="width:90px;">Giao hàng</th>
                            <th style="width:120px;" class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($resultRecentOrders && mysqli_num_rows($resultRecentOrders) > 0) {
                            while ($order = mysqli_fetch_assoc($resultRecentOrders)) {
                                $order_id = intval($order['MaDonHang']);
                                $payment_status = intval($order['DaThanhToan']);
                                $shipping_status = intval($order['TinhTrangGiaoHang']);
                                $tong_tien = floatval($order['TongTien'] ?? 0);
                                ?>
                                <tr>
                                    <td><strong>#<?php echo $order_id; ?></strong></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($order['HoTen'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                                        <small><?php echo htmlspecialchars($order['Email'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($order['NgayDat'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-right"><strong><?php echo number_format($tong_tien, 0, ',', '.'); ?> VNĐ</strong></td>
                                    <td>
                                        <span class="label <?php echo $payment_status ? 'label-success' : 'label-warning'; ?>">
                                            <?php echo $payment_status ? 'Đã TT' : 'Chưa TT'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="label <?php echo $shipping_status ? 'label-success' : 'label-info'; ?>">
                                            <?php echo $shipping_status ? 'Đã giao' : 'Chưa giao'; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-xs btn-info" href="ChiTietDonHang.php?id=<?php echo $order_id; ?>">Chi tiết</a>
                                        <a class="btn btn-xs btn-primary" href="XuatHoaDon.php?id=<?php echo $order_id; ?>" target="_blank">HĐ</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="7" class="text-center text-muted">Chưa có đơn hàng nào</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/LayouttangvanhaiAdmin.php';
