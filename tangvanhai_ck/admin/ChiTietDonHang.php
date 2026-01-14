<?php
session_start();
// Kiem tra dang nhap duoc thuc hien trong layout
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

$pageTitle = 'Chi Tiết Đơn Hàng';

$order_id = intval($_GET['id'] ?? 0);
if ($order_id <= 0) {
    header('Location: QuanLyDonHang.php');
    exit();
}

// Lay thong tin don hang
$sql = "SELECT dh.*, kh.HoTen, kh.Email, kh.DienThoai, kh.DiaChi
        FROM dondathang dh
        INNER JOIN khachhang kh ON dh.MaKH = kh.MaKH
        WHERE dh.MaDonHang = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order_info = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order_info) {
    echo '<div class="alert alert-danger">Đơn hàng không tồn tại</div>';
    require __DIR__ . '/LayouttangvanhaiAdmin.php';
    exit();
}

// Lay chi tiet don hang
$sql_detail = "SELECT ctdh.*, s.TenSach, s.AnhBia
               FROM chitietdathang ctdh
               INNER JOIN sach s ON ctdh.MaSach = s.MaSach
               WHERE ctdh.MaDonHang = ?";
$stmt_detail = mysqli_prepare($conn, $sql_detail);
mysqli_stmt_bind_param($stmt_detail, 'i', $order_id);
mysqli_stmt_execute($stmt_detail);
$detail_result = mysqli_stmt_get_result($stmt_detail);
mysqli_stmt_close($stmt_detail);

ob_start();
?>

<div class="row">
    <div class="col-md-8">
        <h3>Chi Tiết Đơn Hàng #<?php echo $order_id; ?></h3>
        
        <div class="panel panel-default" style="margin-top: 20px;">
            <div class="panel-heading">
                <h4 class="panel-title">Thông Tin Khách Hàng</h4>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tên:</strong> <?php echo htmlspecialchars($order_info['HoTen'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order_info['Email'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order_info['DienThoai'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order_info['DiaChi'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">Chi Tiết Sách</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="width:60px;">Ảnh</th>
                            <th>Tên sách</th>
                            <th style="width:80px;" class="text-center">Số lượng</th>
                            <th style="width:120px;" class="text-right">Đơn giá</th>
                            <th style="width:120px;" class="text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        if ($detail_result) {
                            while ($item = mysqli_fetch_assoc($detail_result)) {
                                $anh = $item['AnhBia'] ?? '';
                                if ($anh === '') {
                                    $img = 'https://via.placeholder.com/50x70?text=No+Img';
                                } else if (strpos($anh, 'http') === 0) {
                                    $img = $anh;
                                } else if (strpos($anh, 'Images/') === 0) {
                                    $img = '../' . $anh;
                                } else {
                                    $img = '../Images/' . $anh;
                                }
                                
                                $so_luong = intval($item['SoLuong'] ?? 1);
                                $don_gia = floatval($item['DonGia'] ?? 0);
                                $thanh_tien = $so_luong * $don_gia;
                                $total += $thanh_tien;
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="height:50px; width:auto;">
                                    </td>
                                    <td><?php echo htmlspecialchars($item['TenSach'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="text-center"><?php echo $so_luong; ?></td>
                                    <td class="text-right"><?php echo number_format($don_gia, 0, ',', '.'); ?> VNĐ</td>
                                    <td class="text-right"><?php echo number_format($thanh_tien, 0, ',', '.'); ?> VNĐ</td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f5f5f5;">
                            <td colspan="4" class="text-right"><strong>TỔNG CỘNG:</strong></td>
                            <td class="text-right"><strong><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4 class="panel-title">Thông Tin Đơn Hàng</h4>
            </div>
            <div class="panel-body">
                <p><strong>Mã đơn hàng:</strong> #<?php echo $order_id; ?></p>
                <p><strong>Ngày đặt:</strong> <?php echo htmlspecialchars($order_info['NgayDat'] ?: '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Ngày giao:</strong> <?php echo htmlspecialchars($order_info['NgayGiao'] ?: '', ENT_QUOTES, 'UTF-8'); ?></p>
                
                <hr>
                
                <p>
                    <strong>Trạng thái thanh toán:</strong><br>
                    <span class="label <?php echo intval($order_info['DaThanhToan']) ? 'label-success' : 'label-warning'; ?>">
                        <?php echo intval($order_info['DaThanhToan']) ? 'Đã thanh toán' : 'Chưa thanh toán'; ?>
                    </span>
                </p>
                
                <p>
                    <strong>Trạng thái giao hàng:</strong><br>
                    <span class="label <?php echo intval($order_info['TinhTrangGiaoHang']) ? 'label-success' : 'label-info'; ?>">
                        <?php echo intval($order_info['TinhTrangGiaoHang']) ? 'Đã giao' : 'Chưa giao'; ?>
                    </span>
                </p>

                <hr>
                
                <div class="btn-group btn-block" role="group">
                    <a class="btn btn-default" href="QuanLyDonHang.php">← Quay lại</a>
                    <a class="btn btn-primary" href="XuatHoaDon.php?id=<?php echo $order_id; ?>" target="_blank">In hóa đơn</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/LayouttangvanhaiAdmin.php';
?>
