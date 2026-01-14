<?php
$batdau  = isset($_POST['batdau']) ? intval($_POST['batdau']) : "";
$ketthuc = isset($_POST['ketthuc']) ? intval($_POST['ketthuc']) : "";

ob_start();
?>

<h2>In Bảng Cửu Chương</h2>

<form method="post">
    Bắt đầu từ: <input type="number" name="batdau" value="<?= $batdau ?>"><br><br>
    Kết thúc tại: <input type="number" name="ketthuc" value="<?= $ketthuc ?>"><br><br>
    <input type="submit" value="In bảng cửu chương">
</form>

<?php
if ($batdau !== "" && $ketthuc !== "" && $batdau <= $ketthuc):
?>
<div style="display:flex; flex-wrap:wrap; gap:20px; margin-top:20px;">
    <?php for ($i = $batdau; $i <= $ketthuc; $i++): ?>
        <div style="border:1px solid #333; padding:10px; width:150px;">
            <b>Bảng <?= $i ?></b><br>
            <?php for ($j=1; $j<=10; $j++): ?>
                <?= "$i x $j = ".($i*$j) ?><br>
            <?php endfor; ?>
        </div>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>
