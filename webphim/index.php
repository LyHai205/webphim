<?php
$title = "Trang chủ";
ob_start();
include "includes/phimdangchieu.php";
?>

<?php
$content = ob_get_clean();
include "includes/layout.php";
?>
    