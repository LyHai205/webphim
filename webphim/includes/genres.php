<?php
    include "includes/connect.php";

    $sql = "SELECT * FROM genres ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);

    // Kiểm tra có dữ liệu hay không
    $genres = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $genres[] = $row;
        }
    }
?>


<div class="container mt-5">
    <div class="row">


       <div class="col-md-2 mb-4">
    <div class="card p-3">
        <h5 class="mb-3"> Khuyến Mãi</h5>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="mb-3 text-center">
                <img 
                    class="img-fluid rounded"
                    src="/webphim/images/<?php echo $row['poster']; ?>"
                    onerror="this.onerror=null;this.src='/webphim/images/phim1.jpg';"
                    alt="<?php echo $row['title']; ?>"
                >
                <p class="mt-2 mb-0">
                    <strong><?php echo $row['title']; ?></strong>
                </p>
            </div>
        <?php } ?>

    </div>
</div>
