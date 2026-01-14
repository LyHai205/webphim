<?php
session_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

// Lấy ID sách từ URL
$MaSach = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($MaSach <= 0) {
    header('Location: Index.php');
    exit();
}

// Lấy thông tin chi tiết sách
$sql = "SELECT s.*, cd.TenChuDe, nxb.TenNXB 
        FROM sach s 
        LEFT JOIN chude cd ON s.MaCD = cd.MaCD 
        LEFT JOIN nhaxuatban nxb ON s.MaNXB = nxb.MaNXB 
        WHERE s.MaSach = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $MaSach);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$sach = mysqli_fetch_assoc($result);

if (!$sach) {
    header('Location: Index.php');
    exit();
}

$title = htmlspecialchars($sach['TenSach']);

// Xử lý thêm vào giỏ hàng
$thongbao = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['themvaogio'])) {
    $soLuong = isset($_POST['soluong']) ? intval($_POST['soluong']) : 1;
    
    if ($soLuong <= 0) {
        $thongbao = '<div class="alert alert-danger">Số lượng phải lớn hơn 0!</div>';
    } else {
        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['giohang'])) {
            $_SESSION['giohang'] = array();
        }
        
        // Thêm hoặc cập nhật số lượng
        if (isset($_SESSION['giohang'][$MaSach])) {
            $_SESSION['giohang'][$MaSach]['soluong'] += $soLuong;
        } else {
            $_SESSION['giohang'][$MaSach] = array(
                'tensach' => $sach['TenSach'],
                'gia' => $sach['GiaBan'],
                'anhbia' => $sach['AnhBia'],
                'soluong' => $soLuong
            );
        }
        
        $thongbao = '<div class="alert alert-success">Đã thêm sách vào giỏ hàng!</div>';
    }
}

// Lấy sách liên quan (cùng chủ đề)
$sql_related = "SELECT MaSach, TenSach, AnhBia, GiaBan 
                FROM sach 
                WHERE MaCD = ? AND MaSach != ? 
                ORDER BY RAND() 
                LIMIT 3";
$stmt_related = mysqli_prepare($conn, $sql_related);
mysqli_stmt_bind_param($stmt_related, 'ii', $sach['MaCD'], $MaSach);
mysqli_stmt_execute($stmt_related);
$result_related = mysqli_stmt_get_result($stmt_related);

ob_start();
?>

<style>
.product-image {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.product-info {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.product-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 20px;
    border-bottom: 3px solid #3498db;
    padding-bottom: 15px;
}
.price-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}
.price-label {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 5px;
}
.price-value {
    font-size: 32px;
    font-weight: bold;
}
.info-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #495057;
}
.quantity-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 2px dashed #dee2e6;
    margin-top: 20px;
}
.btn-add-cart {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    transition: transform 0.2s;
}
.btn-add-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}
.description-box {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    line-height: 1.8;
}
.section-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}
.related-book {
    transition: transform 0.3s;
    border-radius: 8px;
    overflow: hidden;
}
.related-book:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
</style>

<?php echo $thongbao; ?>

<div class="row">
    <!-- Hình ảnh sách -->
    <div class="col-md-5">
        <div class="product-image">
            <img src="Images/<?php echo htmlspecialchars($sach['AnhBia']); ?>" 
                 alt="<?php echo htmlspecialchars($sach['TenSach']); ?>"
                 class="img-responsive"
                 style="width:100%; max-height:450px; object-fit:contain;">
        </div>
    </div>

    <!-- Thông tin sách -->
    <div class="col-md-7">
        <div class="product-info">
            <h2 class="product-title"><?php echo htmlspecialchars($sach['TenSach']); ?></h2>
            
            <div class="price-box">
                <div class="price-label">Giá bán</div>
                <div class="price-value"><?php echo number_format($sach['GiaBan'], 0, ',', '.'); ?> ₫</div>
            </div>
            
            <table class="table table-hover info-table">
                <tbody>
                    <?php if (!empty($sach['TenChuDe'])): ?>
                    <tr>
                        <th style="width:35%;"><i class="glyphicon glyphicon-tag"></i> Chủ đề:</th>
                        <td>
                            <a href="sachtheochude.php?id=<?php echo $sach['MaCD']; ?>" class="text-primary">
                                <strong><?php echo htmlspecialchars($sach['TenChuDe']); ?></strong>
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($sach['TenNXB'])): ?>
                    <tr>
                        <th><i class="glyphicon glyphicon-home"></i> Nhà xuất bản:</th>
                        <td><?php echo htmlspecialchars($sach['TenNXB']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($sach['NgayCapNhat'])): ?>
                    <tr>
                        <th><i class="glyphicon glyphicon-calendar"></i> Ngày cập nhật:</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($sach['NgayCapNhat'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($sach['SoLuongBan'] > 0): ?>
                    <tr>
                        <th><i class="glyphicon glyphicon-shopping-cart"></i> Đã bán:</th>
                        <td><span class="label label-success"><?php echo number_format($sach['SoLuongBan']); ?> cuốn</span></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Form thêm vào giỏ hàng -->
            <div class="quantity-box">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-sm-4">
                            <label for="soluong" style="font-weight:600; margin-bottom:8px; display:block;">
                                <i class="glyphicon glyphicon-list"></i> Số lượng:
                            </label>
                            <input type="number" class="form-control input-lg" id="soluong" name="soluong" 
                                   value="1" min="1" max="100" style="text-align:center;">
                        </div>
                        <div class="col-sm-8" style="padding-top:29px;">
                            <button type="submit" name="themvaogio" class="btn btn-primary btn-lg btn-block btn-add-cart">
                                <span class="glyphicon glyphicon-shopping-cart"></span> Thêm vào giỏ hàng
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<hr>

<!-- Mô tả sách -->
<?php if (!empty($sach['MoTa'])): ?>
<div class="row">
    <div class="col-md-12">
        <div class="description-box">
            <h3 class="section-title"><i class="glyphicon glyphicon-book"></i> Mô tả sản phẩm</h3>
            <p><?php echo nl2br(htmlspecialchars($sach['MoTa'])); ?></p>
        </div>
    </div>
</div>
<br>
<?php endif; ?>

<!-- Sách liên quan -->
<?php if (mysqli_num_rows($result_related) > 0): ?>
<div class="row">
    <div class="col-md-12">
        <h3 class="section-title"><i class="glyphicon glyphicon-th"></i> Sách liên quan</h3>
    </div>
</div>
<div class="row">
    <?php while ($related = mysqli_fetch_assoc($result_related)): ?>
    <div class="col-sm-4 col-md-4">
        <div class="thumbnail related-book" style="border:none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <a href="Chitietsach.php?id=<?php echo $related['MaSach']; ?>">
                <img src="Images/<?php echo htmlspecialchars($related['AnhBia']); ?>" 
                     alt="<?php echo htmlspecialchars($related['TenSach']); ?>"
                     class="img-responsive"
                     style="width:100%; height:280px; object-fit:cover;">
            </a>
            <div class="caption text-center">
                <h4 style="min-height:50px;">
                    <a href="Chitietsach.php?id=<?php echo $related['MaSach']; ?>" style="color:#2c3e50;">
                        <?php echo htmlspecialchars($related['TenSach']); ?>
                    </a>
                </h4>
                <p style="color:#e74c3c; font-size:18px; font-weight:600;">
                    <?php echo number_format($related['GiaBan'], 0, ',', '.'); ?> ₫
                </p>
                <a href="Chitietsach.php?id=<?php echo $related['MaSach']; ?>" class="btn btn-primary btn-sm" style="border-radius:20px;">
                    <i class="glyphicon glyphicon-eye-open"></i> Xem chi tiết
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
