<?php
session_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require __DIR__ . '/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['giohang']) || count($_SESSION['giohang']) === 0) {
    header('Location: giohang.php');
    exit();
}

$title = 'Đặt hàng';
$errors = [];
$notice = null;

$hoTen = trim($_POST['hoten'] ?? '');
$sdt = trim($_POST['sdt'] ?? '');
$email = trim($_POST['email'] ?? '');
$diaChi = trim($_POST['diachi'] ?? '');
$ngayGiao = $_POST['ngay_giao'] ?? '';
$paymentMethod = $_POST['payment_method'] ?? 'cod';
$sendEmail = isset($_POST['send_email']);

$tongTien = 0;
foreach ($_SESSION['giohang'] as $item) {
    $tongTien += $item['gia'] * $item['soluong'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($hoTen === '') {
        $errors[] = 'Vui lòng nhập họ tên.';
    }
    if ($sdt === '') {
        $errors[] = 'Vui lòng nhập số điện thoại.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if ($diaChi === '') {
        $errors[] = 'Vui lòng nhập địa chỉ giao hàng.';
    }
    if ($ngayGiao === '') {
        $errors[] = 'Vui lòng chọn ngày giao hàng.';
    }
    if (!in_array($paymentMethod, ['cod', 'online'], true)) {
        $paymentMethod = 'cod';
    }

    if (empty($errors)) {
        if ($sendEmail) {
            $mail = new PHPMailer(true);
            $shopEmail = 'vanson05042005@gmail.com';

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = $shopEmail;
                $mail->Password = 'yclp tlgo vudq gbpc';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->CharSet = 'UTF-8';
                $mail->setFrom($shopEmail, 'Sách Online');
                $mail->addAddress($shopEmail, 'Sách Online');
                $mail->addReplyTo($email, $hoTen);
                $mail->addAddress($email, $hoTen);

                $mail->isHTML(true);
                $mail->Subject = 'Xác nhận đơn hàng - Sách Online';

                // Tao URL day du cho anh san pham trong email
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $baseUrl = $protocol . '://' . $host . dirname($_SERVER['PHP_SELF']);

                $orderRows = '';
                foreach ($_SESSION['giohang'] as $MaSach => $item) {
                    $thanhTien = $item['gia'] * $item['soluong'];
                    
                    // Xu ly duong dan anh
                    $anhBia = $item['anhbia'] ?? '';
                    if ($anhBia !== '') {
                        // Neu la URL day du
                        if (strpos($anhBia, 'http') === 0) {
                            $imgUrl = $anhBia;
                        } 
                        // Neu la duong dan tuong doi
                        else {
                            if (strpos($anhBia, 'Images/') === 0) {
                                $imgUrl = $baseUrl . '/' . $anhBia;
                            } else {
                                $imgUrl = $baseUrl . '/Images/' . $anhBia;
                            }
                        }
                    } else {
                        $imgUrl = 'https://via.placeholder.com/60x80?text=No+Image';
                    }
                    
                    $orderRows .= '<tr>' .
                                  '<td style="padding:6px 8px; text-align:center;"><img src="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" alt="Ảnh sách" style="height:60px; width:auto; display:block; margin:0 auto;" /></td>' .
                                  '<td style="padding:6px 8px;">' . htmlspecialchars($item['tensach'], ENT_QUOTES, 'UTF-8') . '</td>' .
                                  '<td style="padding:6px 8px; text-align:center;">' . intval($item['soluong']) . '</td>' .
                                  '<td style="padding:6px 8px; text-align:right;">' . number_format($item['gia'], 0, ',', '.') . ' VNĐ</td>' .
                                  '<td style="padding:6px 8px; text-align:right;">' . number_format($thanhTien, 0, ',', '.') . ' VNĐ</td>' .
                                  '</tr>';
                }

                $mail->Body = '<h3>Thông tin đơn hàng</h3>' .
                    '<p><strong>Họ tên:</strong> ' . htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') . '</p>' .
                    '<p><strong>Số điện thoại:</strong> ' . htmlspecialchars($sdt, ENT_QUOTES, 'UTF-8') . '</p>' .
                    '<p><strong>Email:</strong> ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</p>' .
                    '<p><strong>Địa chỉ giao hàng:</strong> ' . htmlspecialchars($diaChi, ENT_QUOTES, 'UTF-8') . '</p>' .
                    '<p><strong>Ngày giao hàng mong muốn:</strong> ' . htmlspecialchars($ngayGiao, ENT_QUOTES, 'UTF-8') . '</p>' .
                    '<p><strong>Phương thức thanh toán:</strong> ' . ($paymentMethod === 'online' ? 'Thanh toán online qua VNPay' : 'Thanh toán khi nhận hàng (COD)') . '</p>' .
                    '<table border="1" cellspacing="0" cellpadding="0" style="border-collapse:collapse; width:100%; max-width:750px; margin-top:10px;">' .
                        '<thead>' .
                            '<tr style="background:#f5f5f5;">' .
                                '<th style="padding:8px; text-align:center; width:80px;">Ảnh</th>' .
                                '<th style="padding:8px; text-align:left;">Sách</th>' .
                                '<th style="padding:8px; text-align:center; width:60px;">SL</th>' .
                                '<th style="padding:8px; text-align:right; width:120px;">Đơn giá</th>' .
                                '<th style="padding:8px; text-align:right; width:140px;">Thành tiền</th>' .
                            '</tr>' .
                        '</thead>' .
                        '<tbody>' . $orderRows . '</tbody>' .
                        '<tfoot>' .
                            '<tr>' .
                                '<td colspan="4" style="padding:8px; text-align:right;"><strong>Tổng cộng:</strong></td>' .
                                '<td style="padding:8px; text-align:right; color:#d9534f; font-weight:bold;">' . number_format($tongTien, 0, ',', '.') . ' VNĐ</td>' .
                            '</tr>' .
                        '</tfoot>' .
                    '</table>' .
                    '<p style="margin-top:12px;">Cảm ơn bạn đã mua sắm tại Sách Online.</p>';

                $mail->AltBody = "Don hang moi tu {$hoTen} - Tong cong: " . number_format($tongTien, 0, ',', '.') . " VND";
                $mail->send();
            } catch (Exception $e) {
                $errors[] = 'Không gửi được email xác nhận: ' . $mail->ErrorInfo;
            } catch (\Throwable $t) {
                $errors[] = 'Đã có lỗi khi xử lý email: ' . $t->getMessage();
            }
        }

        if (empty($errors)) {
            // Tìm hoặc tạo khách hàng
            $sqlCheckKH = "SELECT MaKH FROM khachhang WHERE Email = ?";
            $stmtCheckKH = mysqli_prepare($conn, $sqlCheckKH);
            mysqli_stmt_bind_param($stmtCheckKH, 's', $email);
            mysqli_stmt_execute($stmtCheckKH);
            $resultCheckKH = mysqli_stmt_get_result($stmtCheckKH);
            
            if (mysqli_num_rows($resultCheckKH) > 0) {
                $rowKH = mysqli_fetch_assoc($resultCheckKH);
                $maKH = $rowKH['MaKH'];
            } else {
                // Tạo khách hàng mới
                $taiKhoan = substr($email, 0, strpos($email, '@'));
                $matKhau = password_hash('123456', PASSWORD_DEFAULT);
                $sqlInsertKH = "INSERT INTO khachhang (HoTen, TaiKhoan, MatKhau, Email, DienThoai, DiaChi) VALUES (?, ?, ?, ?, ?, ?)";
                $stmtInsertKH = mysqli_prepare($conn, $sqlInsertKH);
                mysqli_stmt_bind_param($stmtInsertKH, 'ssssss', $hoTen, $taiKhoan, $matKhau, $email, $sdt, $diaChi);
                
                if (mysqli_stmt_execute($stmtInsertKH)) {
                    $maKH = mysqli_insert_id($conn);
                } else {
                    $errors[] = 'Lỗi tạo tài khoản khách hàng';
                    $maKH = 0;
                }
                mysqli_stmt_close($stmtInsertKH);
            }
            mysqli_stmt_close($stmtCheckKH);
            
            // Lưu đơn hàng nếu khách hàng được tạo/tìm thành công
            if ($maKH > 0 && empty($errors)) {
                $ngayDat = date('Y-m-d H:i:s');
                $ngayGiaoDateTime = $ngayGiao . ' 10:00:00';
                $tinhTrangGiaoHang = 0; // Chưa giao
                $daThanhToan = 0; // Chưa thanh toán, sẽ cập nhật sau khi thanh toán online thành công
                
                $sqlInsertDH = "INSERT INTO dondathang (NgayDat, NgayGiao, TinhTrangGiaoHang, DaThanhToan, MaKH) VALUES (?, ?, ?, ?, ?)";
                $stmtInsertDH = mysqli_prepare($conn, $sqlInsertDH);
                mysqli_stmt_bind_param($stmtInsertDH, 'sssii', $ngayDat, $ngayGiaoDateTime, $tinhTrangGiaoHang, $daThanhToan, $maKH);
                
                if (mysqli_stmt_execute($stmtInsertDH)) {
                    $maDonHang = mysqli_insert_id($conn);
                    
                    // Lưu chi tiết đơn hàng
                    $sqlInsertCTDH = "INSERT INTO chitietdathang (MaDonHang, MaSach, SoLuong, DonGia) VALUES (?, ?, ?, ?)";
                    $stmtInsertCTDH = mysqli_prepare($conn, $sqlInsertCTDH);
                    
                    foreach ($_SESSION['giohang'] as $sachId => $item) {
                        $soLuong = intval($item['soluong']);
                        $donGia = floatval($item['gia']);
                        $sachId = intval($sachId);
                        
                        mysqli_stmt_bind_param($stmtInsertCTDH, 'iiid', $maDonHang, $sachId, $soLuong, $donGia);
                        mysqli_stmt_execute($stmtInsertCTDH);
                    }
                    mysqli_stmt_close($stmtInsertCTDH);
                    
                    // Nếu chọn thanh toán online, chuyển hướng đến trang thanh toán
                    if ($paymentMethod === 'online') {
                        $_SESSION['giohang'] = [];
                        // Dùng vnpay_mock.php để giả lập thanh toán (development)
                        // Khi có tài khoản VNPay thật, đổi thành: vnpay_payment.php
                        header('Location: vnpay_mock.php?order_id=' . $maDonHang);
                        exit();
                    }
                    
                    $notice = $sendEmail
                        ? "Đơn hàng #$maDonHang của {$hoTen} đã được chúng tôi ghi nhận, thông báo đã được gửi đến {$email} của quý khách."
                        : "Đơn hàng #$maDonHang của {$hoTen} đã được chúng tôi ghi nhận.";
                } else {
                    $errors[] = 'Lỗi lưu đơn hàng vào database';
                    $notice = null;
                }
                mysqli_stmt_close($stmtInsertDH);
            }
            
            if (empty($errors)) {
                $_SESSION['giohang'] = [];
            }
        }
    }
}

ob_start();
?>

<h2 class="text-center">ĐẶT HÀNG</h2>
<hr>

<?php if ($notice): ?>
    <div class="alert alert-success"> <?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?> </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul style="margin-bottom:0; padding-left:18px;">
            <?php foreach ($errors as $err): ?>
                <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (!$notice): ?>
<div class="row">
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading"><strong>Thông tin người nhận</strong></div>
            <div class="panel-body">
                <form method="post">
                    <div class="form-group">
                        <label for="hoten">Họ và tên</label>
                        <input type="text" id="hoten" name="hoten" class="form-control" value="<?php echo htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="sdt">Số điện thoại</label>
                        <input type="tel" id="sdt" name="sdt" class="form-control" value="<?php echo htmlspecialchars($sdt, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="diachi">Địa chỉ giao hàng</label>
                        <textarea id="diachi" name="diachi" rows="3" class="form-control" required><?php echo htmlspecialchars($diaChi, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="ngay_giao">Ngày giao hàng mong muốn</label>
                        <input type="date" id="ngay_giao" name="ngay_giao" class="form-control" value="<?php echo htmlspecialchars($ngayGiao, ENT_QUOTES, 'UTF-8'); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phương thức thanh toán</label>
                        <div class="radio">
                            <label>
                                <input type="radio" name="payment_method" value="cod" <?php echo $paymentMethod === 'cod' ? 'checked' : ''; ?>> Thanh toán khi nhận hàng (COD)
                            </label>
                        </div>
                        <div class="radio">
                            <label>
                                <input type="radio" name="payment_method" value="online" <?php echo $paymentMethod === 'online' ? 'checked' : ''; ?>> Thanh toán online qua VNPay
                            </label>
                        </div>
                        <p class="help-block" style="margin-bottom:0;">
                            <i class="glyphicon glyphicon-info-sign"></i>
                            Thanh toán online: Bạn sẽ được chuyển đến trang VNPay để thanh toán an toàn bằng thẻ ATM/Visa/MasterCard/QR Code.
                        </p>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="send_email" <?php echo $sendEmail || $_SERVER['REQUEST_METHOD'] !== 'POST' ? 'checked' : ''; ?>> Gửi thông tin đơn hàng về email trên
                        </label>
                    </div>
                    <button type="submit" class="btn btn-success">Gửi đơn hàng</button>
                    <a href="giohang.php" class="btn btn-default">Quay lại giỏ hàng</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-info">
            <div class="panel-heading"><strong>Thông tin đơn hàng</strong></div>
            <div class="panel-body">
                <div class="alert alert-info" style="padding:10px 12px;">
                    <strong>Thanh toán:</strong>
                    <?php if ($paymentMethod === 'online'): ?>
                        Thanh toán online qua VNPay
                    <?php else: ?>
                        Thanh toán khi nhận hàng (COD)
                    <?php endif; ?>
                    <span style="display:block; margin-top:4px;">
                        <?php if ($paymentMethod === 'online'): ?>
                            Bạn sẽ được chuyển đến trang VNPay để thanh toán sau khi nhấn "Gửi đơn hàng".
                        <?php else: ?>
                            Bạn sẽ thanh toán khi nhận hàng.
                        <?php endif; ?>
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sách</th>
                                <th class="text-center" style="width:80px;">SL</th>
                                <th class="text-right" style="width:120px;">Đơn giá</th>
                                <th class="text-right" style="width:140px;">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['giohang'] as $MaSach => $item): 
                                $thanhTien = $item['gia'] * $item['soluong'];
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['tensach'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="text-center"><?php echo intval($item['soluong']); ?></td>
                                <td class="text-right"><?php echo number_format($item['gia'], 0, ',', '.'); ?> VNĐ</td>
                                <td class="text-right"><?php echo number_format($thanhTien, 0, ',', '.'); ?> VNĐ</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="info">
                                <td colspan="3" class="text-right"><strong>Tổng cộng:</strong></td>
                                <td class="text-right"><strong style="color:#d9534f; font-size:16px;"><?php echo number_format($tongTien, 0, ',', '.'); ?> VNĐ</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();

$contentScripts = <<<HTML
<script>
(function() {
    var paymentRadios = document.querySelectorAll('input[name="payment_method"]');

    paymentRadios.forEach(function(r) {
        r.addEventListener('change', function() {
            // Không cần làm gì thêm, chỉ cần chọn phương thức thanh toán
        });
    });
})();
</script>
HTML;

$content .= $contentScripts;
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>