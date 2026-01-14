<?php
session_start();

require 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$title = 'Tim kiem sach';
$keyword = isset($_GET['strSearch']) ? trim($_GET['strSearch']) : '';
$result = null;
$errorMsg = '';

if ($keyword !== '') {
    $keywordEscaped = mysqli_real_escape_string($conn, $keyword);
    $sql = "SELECT MaSach, TenSach, AnhBia, GiaBan FROM sach WHERE TenSach LIKE '%$keywordEscaped%' OR MoTa LIKE '%$keywordEscaped%' ORDER BY TenSach";
    $result = mysqli_query($conn, $sql);

    if ($result === false) {
        $errorMsg = 'Co loi xay ra khi tim kiem. Vui long thu lai sau.';
    }
}

ob_start();
?>

<div class="search-results">
    <?php if ($keyword === ''): ?>
        <div class="alert alert-warning">
            Vui long nhap tu khoa de tim kiem sach.
        </div>
    <?php elseif ($errorMsg): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php elseif ($result && mysqli_num_rows($result) > 0): ?>
        <h2 class="text-center" style="color:#d9534f;">Ket qua tim duoc voi tu khoa <?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?></h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="active">
                        <th>Ten sach</th>
                        <th>Hinh sach</th>
                        <th>Gia ban (VND)</th>
                        <th>Xem chi tiet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['TenSach'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td style="width:120px;">
                                <img src="Images/<?php echo htmlspecialchars($row['AnhBia'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($row['TenSach'], ENT_QUOTES, 'UTF-8'); ?>" class="img-responsive" style="max-height:140px; margin:0 auto;">
                            </td>
                            <td><?php echo number_format((float)$row['GiaBan'], 0, ',', '.'); ?></td>
                            <td>
                                <a class="btn btn-info btn-sm" href="Chitietsach.php?id=<?php echo urlencode($row['MaSach']); ?>">Xem chi tiet</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-danger" style="font-size:18px;">
            Khong tim thay ket qua nao voi tu khoa <?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>.
        </div>
    <?php endif; ?>
</div>

<?php
if ($result instanceof mysqli_result) {
    mysqli_free_result($result);
}

$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
