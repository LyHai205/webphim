<?php
// Kiểm tra và tạo bảng slider nếu chưa tồn tại
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'slider'");
if (mysqli_num_rows($checkTable) == 0) {
    // Tạo bảng slider
    $createTable = "CREATE TABLE `slider` (
        `MaSlider` int(11) NOT NULL AUTO_INCREMENT,
        `TieuDe` varchar(200) DEFAULT NULL,
        `MoTa` text DEFAULT NULL,
        `HinhAnh` varchar(100) NOT NULL,
        `ThuTu` int(11) DEFAULT 0,
        `TrangThai` tinyint(4) DEFAULT 1,
        PRIMARY KEY (`MaSlider`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    mysqli_query($conn, $createTable);
    
    // Thêm dữ liệu mẫu
    $insertData = "INSERT INTO `slider` (`TieuDe`, `MoTa`, `HinhAnh`, `ThuTu`, `TrangThai`) VALUES
    ('Sách Công Nghệ Thông Tin', 'Khám phá thế giới công nghệ với những cuốn sách hay nhất', '01.jpg', 1, 1),
    ('Sách Lập Trình', 'Nâng cao kỹ năng lập trình của bạn', '02.jpg', 2, 1),
    ('Sách Trí Tuệ Nhân Tạo', 'Tìm hiểu về AI và Machine Learning', '03.jpg', 3, 1)";
    mysqli_query($conn, $insertData);
}

$legacyImages = [
    'THCB.jpg' => '01.jpg',
    'slider1.jpg' => '01.jpg',
    'slider2.jpg' => '02.jpg',
    'slider3.jpg' => '03.jpg',
    'slider4.jpg' => '04.jpg',
    'slider5.jpg' => '05.jpg',
    'slider6.jpg' => '06.jpg'
];

foreach ($legacyImages as $old => $replacement) {
    $oldEscaped = mysqli_real_escape_string($conn, $old);
    $newEscaped = mysqli_real_escape_string($conn, $replacement);
    mysqli_query($conn, "UPDATE slider SET HinhAnh = '$newEscaped' WHERE HinhAnh = '$oldEscaped'");
}

$imageDirectory = realpath(__DIR__ . '/../Images/Slider');
$availableImages = [];
if ($imageDirectory !== false) {
    foreach (scandir($imageDirectory) as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $fullPath = $imageDirectory . DIRECTORY_SEPARATOR . $file;
        if (is_file($fullPath)) {
            $availableImages[strtolower($file)] = $file;
        }
    }
}

$legacyBasenameMap = [
    'slider1' => '01.jpg',
    'slider2' => '02.jpg',
    'slider3' => '03.jpg',
    'slider4' => '04.jpg',
    'slider5' => '05.jpg',
    'slider6' => '06.jpg',
    'thcb' => '01.jpg',
    '01p' => '01.jpg',
    's1' => '01.jpg',
    's2' => '02.jpg',
    's3' => '03.jpg',
    's4' => '04.jpg',
    's5' => '05.jpg',
    's6' => '06.jpg'
];

// Lấy dữ liệu slider từ database
$sql = "SELECT * FROM slider WHERE TrangThai = 1 ORDER BY ThuTu";
$result = mysqli_query($conn, $sql);

$sliders = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sliders[] = $row;
    }
}

$processedSliders = [];
foreach ($sliders as $row) {
    $imageName = trim($row['HinhAnh']);
    $resolvedName = null;

    $lowerName = strtolower($imageName);
    if (isset($availableImages[$lowerName])) {
        $resolvedName = $availableImages[$lowerName];
    } else {
        $baseName = strtolower(pathinfo($imageName, PATHINFO_FILENAME));
        if (isset($legacyBasenameMap[$baseName])) {
            $resolvedName = $legacyBasenameMap[$baseName];
        } else {
            foreach ($availableImages as $candidate) {
                if (strtolower(pathinfo($candidate, PATHINFO_FILENAME)) === $baseName) {
                    $resolvedName = $candidate;
                    break;
                }
            }
        }
    }

    if (!$resolvedName) {
        continue;
    }

    if ($resolvedName !== $imageName) {
        $newEscaped = mysqli_real_escape_string($conn, $resolvedName);
        $id = (int) $row['MaSlider'];
        mysqli_query($conn, "UPDATE slider SET HinhAnh = '$newEscaped' WHERE MaSlider = $id");
    }

    $row['ResolvedImage'] = $resolvedName;
    $processedSliders[] = $row;
}

$sliders = $processedSliders;
?>

<div class="container">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">

            <div id="carousel1" class="carousel slide" data-ride="carousel">

                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <?php for ($i = 0; $i < count($sliders); $i++) : ?>
                        <li data-target="#carousel1" 
                            data-slide-to="<?php echo $i; ?>"
                            class="<?php echo ($i == 0) ? 'active' : ''; ?>">
                        </li>
                    <?php endfor; ?>
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">

                    <?php foreach ($sliders as $key => $row):
                        $active = ($key == 0) ? 'active' : '';
                        $imageSrc = 'Images/Slider/' . $row['ResolvedImage'];
                    ?>

                    <div class="item <?php echo $active; ?>">
                        <img class="img-responsive" 
                             src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8'); ?>" 
                             alt="<?php echo htmlspecialchars($row['TieuDe'], ENT_QUOTES, 'UTF-8'); ?>"
                             style="width:100%; height:400px; object-fit:cover;">

                        <div class="carousel-caption">
                            <h3><?php echo htmlspecialchars($row['TieuDe'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($row['MoTa'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>

                <!-- Controls -->
                <a class="left carousel-control" href="#carousel1" data-slide="prev">
                    <span class="icon-prev"></span>
                </a>
                <a class="right carousel-control" href="#carousel1" data-slide="next">
                    <span class="icon-next"></span>
                </a>

            </div>
        </div>
    </div>
</div>
