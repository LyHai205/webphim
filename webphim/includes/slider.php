<?php
include "includes/connect.php";

$sql = "SELECT * FROM slider ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<div id="mainSlider"
     class="carousel slide carousel-fade"
     data-ride="carousel"
     data-interval="3000">

    <!-- Indicators -->
    <ol class="carousel-indicators">
        <?php
        $i = 0;
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <li data-target="#mainSlider"
                data-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>">
            </li>
        <?php $i++; } ?>
    </ol>

    <!-- Slides -->
    <div class="carousel-inner">
        <?php
        mysqli_data_seek($result, 0);
        $first = true;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="carousel-item <?= $first ? 'active' : '' ?>">
                 <img src="/webphim/images/<?= htmlspecialchars($row['AnhSL']) ?>"
                     onerror="this.onerror=null;this.src='/webphim/images/1765437979_banner1.png';"
                     class="d-block w-100 slider-img"
                     alt="Slider">
            </div>
        <?php
            $first = false;
        }
        ?>
    </div>

    <!-- Controls -->
    <a class="carousel-control-prev" href="#mainSlider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </a>

    <a class="carousel-control-next" href="#mainSlider" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
    </a>

</div>
