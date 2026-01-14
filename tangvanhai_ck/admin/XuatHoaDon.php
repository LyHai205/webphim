<?php
session_start();
require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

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
    header('Location: QuanLyDonHang.php');
    exit();
}

// Lay chi tiet don hang
$sql_detail = "SELECT ctdh.*, s.TenSach
               FROM chitietdathang ctdh
               INNER JOIN sach s ON ctdh.MaSach = s.MaSach
               WHERE ctdh.MaDonHang = ?";
$stmt_detail = mysqli_prepare($conn, $sql_detail);
mysqli_stmt_bind_param($stmt_detail, 'i', $order_id);
mysqli_stmt_execute($stmt_detail);
$detail_result = mysqli_stmt_get_result($stmt_detail);
mysqli_stmt_close($stmt_detail);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hóa Đơn #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        body { padding: 20px; font-family: Arial, sans-serif; }
        .invoice-header { border-bottom: 2px solid #333; margin-bottom: 20px; padding-bottom: 10px; }
        .invoice-title { font-size: 24px; font-weight: bold; }
        .invoice-detail { margin: 20px 0; }
        .invoice-detail table { width: 100%; border-collapse: collapse; }
        .invoice-detail th, .invoice-detail td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .invoice-detail th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .total-row { background-color: #f9f9f9; font-weight: bold; }
        .signature { margin-top: 40px; }
        .signature-line { display: inline-block; border-top: 1px solid #000; width: 150px; margin-left: 50px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <div class="invoice-header">
            <div class="invoice-title">HÓA ĐƠN ĐẶT HÀNG</div>
            <div>Mã đơn hàng: #<?php echo $order_id; ?></div>
        </div>

        <div class="row invoice-detail">
            <div class="col-md-6">
                <h5><strong>Thông Tin Khách Hàng</strong></h5>
                <p><strong>Tên:</strong> <?php echo htmlspecialchars($order_info['HoTen'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order_info['Email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order_info['DienThoai'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order_info['DiaChi'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="col-md-6">
                <h5><strong>Thông Tin Đơn Hàng</strong></h5>
                <p><strong>Ngày đặt:</strong> <?php echo htmlspecialchars($order_info['NgayDat'] ?: '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Ngày giao:</strong> <?php echo htmlspecialchars($order_info['NgayGiao'] ?: '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Trạng thái thanh toán:</strong> <?php echo intval($order_info['DaThanhToan']) ? 'Đã thanh toán' : 'Chưa thanh toán'; ?></p>
                <p><strong>Trạng thái giao hàng:</strong> <?php echo intval($order_info['TinhTrangGiaoHang']) ? 'Đã giao' : 'Chưa giao'; ?></p>
            </div>
        </div>

        <table class="table table-striped table-bordered" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th style="width: 40px;">STT</th>
                    <th>Tên sách</th>
                    <th style="width: 100px;" class="text-right">Đơn giá</th>
                    <th style="width: 80px;" class="text-right">Số lượng</th>
                    <th style="width: 120px;" class="text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stt = 1;
                $total = 0;
                if ($detail_result) {
                    while ($item = mysqli_fetch_assoc($detail_result)) {
                        $so_luong = intval($item['SoLuong'] ?? 1);
                        $don_gia = floatval($item['DonGia'] ?? 0);
                        $thanh_tien = $so_luong * $don_gia;
                        $total += $thanh_tien;
                        ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td><?php echo htmlspecialchars($item['TenSach'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-right"><?php echo number_format($don_gia, 0, ',', '.'); ?> VNĐ</td>
                            <td class="text-right"><?php echo $so_luong; ?></td>
                            <td class="text-right"><?php echo number_format($thanh_tien, 0, ',', '.'); ?> VNĐ</td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right; border: none; padding-top: 15px;">TỔNG CỘNG:</td>
                    <td style="text-align: right; border: none; padding-top: 15px;"><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</td>
                </tr>
            </tfoot>
        </table>

        <div class="signature">
            <div class="row">
                <div class="col-md-4 text-center">
                    <p>Người đặt hàng</p>
                    <div class="signature-line"></div>
                </div>
                <div class="col-md-4 text-center">
                </div>
                <div class="col-md-4 text-center">
                    <p>Người lập</p>
                    <div class="signature-line"></div>
                </div>
            </div>
        </div>

        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button class="btn btn-primary" onclick="window.print();">In hóa đơn</button>
            <button class="btn btn-default" onclick="window.history.back();">Quay lại</button>
        </div>
    </div>
</body>
</html>
