<?php
session_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$title = "Giỏ Hàng";
$thongbao = '';
$loaiThongbao = '';

// Xử lý cập nhật số lượng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $MaSach = isset($_POST['MaSach']) ? intval($_POST['MaSach']) : 0;
    
    if ($action === 'update' && isset($_POST['soluong'])) {
        $soLuong = intval($_POST['soluong']);
        $tensach = isset($_POST['tensach']) ? $_POST['tensach'] : 'sách';
        
        if ($soLuong <= 0) {
            $thongbao = 'Số lượng phải lớn hơn 0!';
            $loaiThongbao = 'danger';
        } elseif ($soLuong > 100) {
            $thongbao = 'Số lượng không được vượt quá 100!';
            $loaiThongbao = 'danger';
        } elseif (isset($_SESSION['giohang'][$MaSach])) {
            $_SESSION['giohang'][$MaSach]['soluong'] = $soLuong;
            $thongbao = 'Cập nhật số lượng "' . htmlspecialchars($tensach) . '" thành công!';
            $loaiThongbao = 'success';
        }
    } elseif ($action === 'delete' && isset($_SESSION['giohang'][$MaSach])) {
        $tensach = isset($_POST['tensach']) ? $_POST['tensach'] : 'sách';
        unset($_SESSION['giohang'][$MaSach]);
        $thongbao = 'Đã xóa "' . htmlspecialchars($tensach) . '" khỏi giỏ hàng!';
        $loaiThongbao = 'info';
    } elseif ($action === 'clear') {
        $_SESSION['giohang'] = array();
        $thongbao = 'Đã xóa toàn bộ giỏ hàng!';
        $loaiThongbao = 'info';
    }
    
    // Nếu không phải AJAX, redirect và lưu thông báo
    if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
        // AJAX request - return JSON
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $loaiThongbao !== 'danger',
            'message' => $thongbao,
            'type' => $loaiThongbao
        ]);
        exit();
    } else {
        // Normal request - redirect
        $_SESSION['thongbao'] = $thongbao;
        $_SESSION['loaiThongbao'] = $loaiThongbao;
        header('Location: giohang.php');
        exit();
    }
}

// Lấy thông báo từ session
if (isset($_SESSION['thongbao'])) {
    $thongbao = $_SESSION['thongbao'];
    $loaiThongbao = $_SESSION['loaiThongbao'];
    unset($_SESSION['thongbao']);
    unset($_SESSION['loaiThongbao']);
}

$tongTien = 0;
ob_start();
?>

<h2 class="text-center">GIỎ HÀNG CỦA BẠN</h2>
<hr>

<!-- Hiển thị thông báo -->
<?php if (!empty($thongbao)): ?>
    <div class="alert alert-<?php echo $loaiThongbao; ?> alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong><?php 
            if ($loaiThongbao === 'success') echo 'Thành công! ';
            elseif ($loaiThongbao === 'danger') echo 'Lỗi! ';
            elseif ($loaiThongbao === 'info') echo 'Thông báo: ';
        ?></strong>
        <?php echo $thongbao; ?>
    </div>
<?php endif; ?>

<?php if (!isset($_SESSION['giohang']) || count($_SESSION['giohang']) == 0): ?>
    <div class="alert alert-info text-center">
        <h4>Giỏ hàng của bạn đang trống!</h4>
        <p><a href="index.php" class="btn btn-primary">Tiếp tục mua sắm</a></p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr class="info">
                    <th width="10%" class="text-center">Ảnh</th>
                    <th width="30%">Tên sách</th>
                    <th width="12%" class="text-right">Đơn giá</th>
                    <th width="18%" class="text-center">Số lượng</th>
                    <th width="15%" class="text-right">Thành tiền</th>
                    <th width="15%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['giohang'] as $MaSach => $item): 
                    $thanhTien = $item['gia'] * $item['soluong'];
                    $tongTien += $thanhTien;
                ?>
                <tr>
                    <td class="text-center">
                        <img src="Images/<?php echo htmlspecialchars($item['anhbia']); ?>" 
                             alt="<?php echo htmlspecialchars($item['tensach']); ?>"
                             style="width:60px; height:80px; object-fit:cover;">
                    </td>
                    <td>
                        <a href="Chitietsach.php?id=<?php echo $MaSach; ?>">
                            <?php echo htmlspecialchars($item['tensach']); ?>
                        </a>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($item['gia'], 0, ',', '.'); ?> VNĐ
                    </td>
                    <td class="text-center">
                        <form method="post" style="display:inline;" class="form-cap-nhat">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="MaSach" value="<?php echo $MaSach; ?>">
                            <input type="hidden" name="tensach" value="<?php echo htmlspecialchars($item['tensach']); ?>">
                            <div class="input-group" style="width:130px;">
                                <input type="number" name="soluong" value="<?php echo $item['soluong']; ?>" 
                                       min="1" max="100" class="form-control text-center"
                                       style="padding: 5px;">
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-info btn-sm" 
                                            title="Cập nhật số lượng">
                                        <span class="glyphicon glyphicon-refresh"></span>
                                    </button>
                                </span>
                            </div>
                        </form>
                    </td>
                    <td class="text-right">
                        <strong><?php echo number_format($thanhTien, 0, ',', '.'); ?> VNĐ</strong>
                    </td>
                    <td class="text-center">
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="MaSach" value="<?php echo $MaSach; ?>">
                            <input type="hidden" name="tensach" value="<?php echo htmlspecialchars($item['tensach']); ?>">
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Bạn có chắc muốn xóa sách này?')"
                                    title="Xóa sách">
                                <span class="glyphicon glyphicon-trash"></span> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="success">
                    <td colspan="5" class="text-right"><strong style="font-size:16px;">TỔNG TIỀN:</strong></td>
                    <td class="text-center">
                        <strong style="font-size:18px; color:#d9534f;">
                            <?php echo number_format($tongTien, 0, ',', '.'); ?> VNĐ
                        </strong>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="row" style="margin-top:20px;">
        <div class="col-md-4">
            <a href="index.php" class="btn btn-default btn-block">
                <span class="glyphicon glyphicon-chevron-left"></span> Tiếp tục mua sắm
            </a>
        </div>
        <div class="col-md-4 text-center">
            <form method="post" style="display:inline-block; width:100%;">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-warning btn-block"
                        onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                    <span class="glyphicon glyphicon-remove"></span> Xóa giỏ hàng
                </button>
            </form>
        </div>
        <div class="col-md-4">
            <a href="dathang.php" class="btn btn-success btn-block">
                <span class="glyphicon glyphicon-send"></span> Đặt hàng
            </a>
        </div>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>

<script>
// JavaScript để cải thiện chức năng cập nhật
document.addEventListener('DOMContentLoaded', function() {
    // Xác nhận trước khi cập nhật số lượng nếu thay đổi quá lớn
    const updateForms = document.querySelectorAll('.form-cap-nhat');
    
    updateForms.forEach(form => {
        const input = form.querySelector('input[name="soluong"]');
        const originalValue = input.value;
        
        form.addEventListener('submit', function(e) {
            const newValue = parseInt(input.value);
            
            // Kiểm tra số lượng hợp lệ
            if (newValue < 1) {
                e.preventDefault();
                alert('Số lượng phải lớn hơn 0!');
                input.value = originalValue;
                input.focus();
                return false;
            }
            
            if (newValue > 100) {
                e.preventDefault();
                alert('Số lượng không được vượt quá 100!');
                input.value = originalValue;
                input.focus();
                return false;
            }
            
            // Nếu thay đổi lớn, hỏi xác nhận
            if (Math.abs(newValue - originalValue) > 5) {
                if (!confirm('Bạn muốn cập nhật số lượng từ ' + originalValue + ' thành ' + newValue + '?')) {
                    e.preventDefault();
                    input.value = originalValue;
                    return false;
                }
            }
        });
    });
});
</script>
