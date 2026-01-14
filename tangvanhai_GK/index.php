<?php
session_start();
$title = "Trang chủ";
ob_start();
include 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$sql = "SELECT MaSach, TenSach, AnhBia FROM sach ORDER BY NgayCapNhat DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
?>

<?php if (isset($_SESSION['UserName'])): ?>
  <div class="alert alert-info">
    <strong>Chào mừng, <?php echo htmlspecialchars($_SESSION['UserName']); ?>!</strong> Bạn đã đăng nhập thành công.
  </div>
<?php endif; ?>

<h2 class="text-center">SÁCH CỦA NHÀ XUẤT BẢN: Tăng Văn Hải</h2>
<hr>

<div class="row text-center">
<?php
$i = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $i++;
?>
    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-6 <?php if ($i % 3 == 0) echo 'hidden-xs'; ?>">
        <div class="thumbnail">

            <a href="Chitietsach.php?id=<?php echo $row['MaSach']; ?>">
                <img src="Images/<?php echo $row['AnhBia']; ?>" 
                     alt="Thumbnail Image"
                     class="img-responsive img-rounded imgbook"
                     style="width:100%; height:300px; object-fit:cover;">
            </a>

            <div class="caption">
                <h4 style="min-height:70px;">
                    <a href="Chitietsach.php?id=<?php echo $row['MaSach']; ?>">
                        <?php echo htmlspecialchars($row['TenSach']); ?>
                    </a>
                </h4>

                <p>
                    <a href="ThemVaoGioHang.php?id=<?php echo $row['MaSach']; ?>&url=<?php 
                        $currentUrl = "https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
                        echo urlencode($currentUrl);
                    ?>" class="btn btn-primary">
                        <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span> Thêm vào giỏ
                    </a>
                </p>
            </div>

        </div>
    </div>
<?php
}
?>
</div>
<nav class="text-center">
    <ul class="pagination">
        <li>
            <a href="#" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>

        <li class="active"><a href="#">1</a></li>
        <li><a href="#">2</a></li>
        <li><a href="#">3</a></li>
        <li><a href="#">4</a></li>
        <li class="disabled"><a href="#">5</a></li>

        <li>
            <a href="#" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
    </ul>
</nav>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>