<?php
$noidung = $_POST['noidung'] ?? "";
$maunen  = $_POST['maunen'] ?? "";
$mauchu  = $_POST['mauchu'] ?? "";

// Hàm chuẩn hóa màu: nếu chưa có # thì thêm #, nếu rỗng thì mặc định #000000
function chuanHoaMau($mau, $macDinh = "000000") {
    $mau = trim($mau);
    if ($mau === "") {
        return "#$macDinh";
    }
    // Loại bỏ # nếu người dùng nhập sẵn
    $mau = ltrim($mau, "#");
    // Chỉ lấy 6 ký tự hợp lệ (HEX)
    $mau = substr($mau, 0, 6);
    return "#$mau";
}

$maunen = chuanHoaMau($maunen, "ffffff"); // Mặc định nền trắng
$mauchu = chuanHoaMau($mauchu, "000000"); // Mặc định chữ đen

ob_start(); 
?>

<h2>Định màu chữ - màu nền</h2>

<form method="post">
    Nội dung: <input type="text" name="noidung" value="<?= htmlspecialchars($noidung) ?>"><br><br>
    Màu nền (VD: 00ff00): <input type="text" name="maunen" value="<?= htmlspecialchars(ltrim($maunen, "#")) ?>"><br><br>
    Màu chữ (VD: ff0000): <input type="text" name="mauchu" value="<?= htmlspecialchars(ltrim($mauchu, "#")) ?>"><br><br>
    <input type="submit" value="Xem kết quả">
</form>

<?php if ($noidung != ""): ?>
<div style="
    margin-top:20px;
    padding:10px;
    text-align:center;
    font-size:22px;
    background:<?= $maunen ?>;
    color:<?= $mauchu ?>;
">
    <?= htmlspecialchars($noidung) ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
