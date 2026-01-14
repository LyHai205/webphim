<?php
// File tạo bảng slider
$servername = "localhost";
$username = "tangvanhai";
$password = "tangvanhai123";
$dbname = "tangvanhai_sachonline";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die('Kết nối thất bại: ' . mysqli_connect_error());
}

echo "Đã kết nối database thành công!<br><br>";

// Tạo bảng slider
$sql = "CREATE TABLE IF NOT EXISTS `slider` (
  `MaSlider` int(11) NOT NULL AUTO_INCREMENT,
  `TieuDe` varchar(200) DEFAULT NULL,
  `MoTa` text DEFAULT NULL,
  `HinhAnh` varchar(100) NOT NULL,
  `ThuTu` int(11) DEFAULT 0,
  `TrangThai` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`MaSlider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $sql)) {
    echo "✓ Tạo bảng slider thành công!<br>";
} else {
    echo "✗ Lỗi khi tạo bảng: " . mysqli_error($conn) . "<br>";
}

// Kiểm tra xem đã có dữ liệu chưa
$check = mysqli_query($conn, "SELECT COUNT(*) as total FROM slider");
$row = mysqli_fetch_assoc($check);

if ($row['total'] == 0) {
    // Thêm dữ liệu mẫu
    $sql = "INSERT INTO `slider` (`TieuDe`, `MoTa`, `HinhAnh`, `ThuTu`, `TrangThai`) VALUES
    ('Sách Công Nghệ Thông Tin', 'Khám phá thế giới công nghệ với những cuốn sách hay nhất', 'slider1.jpg', 1, 1),
    ('Sách Lập Trình', 'Nâng cao kỹ năng lập trình của bạn', 'slider2.jpg', 2, 1),
    ('Sách Trí Tuệ Nhân Tạo', 'Tìm hiểu về AI và Machine Learning', 'slider3.jpg', 3, 1)";
    
    if (mysqli_query($conn, $sql)) {
        echo "✓ Thêm dữ liệu mẫu thành công!<br>";
    } else {
        echo "✗ Lỗi khi thêm dữ liệu: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "✓ Bảng đã có " . $row['total'] . " bản ghi<br>";
}

// Hiển thị dữ liệu
echo "<br><h3>Dữ liệu trong bảng slider:</h3>";
$result = mysqli_query($conn, "SELECT * FROM slider");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>MaSlider</th><th>TieuDe</th><th>MoTa</th><th>HinhAnh</th><th>ThuTu</th><th>TrangThai</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['MaSlider'] . "</td>";
    echo "<td>" . $row['TieuDe'] . "</td>";
    echo "<td>" . $row['MoTa'] . "</td>";
    echo "<td>" . $row['HinhAnh'] . "</td>";
    echo "<td>" . $row['ThuTu'] . "</td>";
    echo "<td>" . $row['TrangThai'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br><br><a href='index.php'>← Quay lại trang chủ</a>";

mysqli_close($conn);
?>
