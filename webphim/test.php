


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BETU CINEMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<link rel="stylesheet" href="/webphim/css/style.css">
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#"> <img src="/webphim/images/logo.png">BETU CINEMA</a>
       <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active"><a class="nav-link" href="#">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Chọn phim</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
            </ul>
        </div>
    </nav>

    <!-- Banner -->
    <div id="heroBannerSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="500" >
                    <div class="row">
       
        
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <div id="carousel1" class="carousel slide">
          <ol class="carousel-indicators">
            <li data-target="#carousel1" data-slide-to="0" class="active"> </li>
            <li data-target="#carousel1" data-slide-to="1" class=""> </li>
            <li data-target="#carousel1" data-slide-to="2" class=""> </li>
            <li data-target="#carousel1" data-slide-to="3" class=""> </li>
            <li data-target="#carousel1" data-slide-to="4" class=""> </li>
            <li data-target="#carousel1" data-slide-to="5" class=""> </li>
          </ol>
          <div class="carousel-inner">
  <?php
           
            $isFirst = true;
            
            // Kiểm tra xem có dữ liệu trả về hay không
            if ($result && $result->num_rows > 0) {
                
                // Lặp qua từng hàng dữ liệu (slide)
                while ($row = $result->fetch_assoc()) {
                    // Nếu là slide đầu tiên, thêm class 'active'
                    $activeClass = $isFirst ? "active" : "";
                    $isFirst = false; // Đặt lại là false cho các slide sau
            ?>
                <!-- Khối Item của Carousel -->
                <div class="item <?= $activeClass ?>">
                    <!-- Đường dẫn ảnh: Images/Tên_file_ảnh (Lưu ý: phải đảm bảo file ảnh tồn tại) -->
                    <img class="img-responsive" 
                        src="/webphim/images/<?php echo htmlspecialchars($row['AnhSL']) ?>" 
                         alt="Slide Image">
                    
                    <!-- Caption -->
                    <div class="carousel-caption">
                        <h3><?php echo htmlspecialchars($row['TenSL']) ?></h3>
                    </div>
                </div>
            <?php 
                } // End while loop
            } else {
                // Hiển thị thông báo nếu không có dữ liệu
                echo "<div class='item active'><div class='carousel-caption'>Không có dữ liệu slider.</div></div>";
            }
            ?>

</div>

 <?php
        require "connect.php";
        $sql = "SELECT * FROM movies LIMIT 8";   
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            die("Lỗi Truy Vấn SQL: " . mysqli_error($conn)); 
        }
    ?>
    <!-- Danh sách phim -->
    <div class="container mt-5">
        <h2 class="mb-4">Phim đang chiếu</h2>
        <div class="row">
            <?php
                while ($row = mysqli_fetch_assoc($result)): 
            ?>
                <div class="col-md-3 mb-4"> 
                    <div class="card h-100"> 
                        <img src="/webphim/images/<?php echo $row['image']; ?>" class="card-img-top custom-img-poster" alt="Poster phim"> 
                        <div class="card-body d-flex flex-column"> 
                            <h5 class="card-title"><?php echo $row['title'];?></h5>
                            <p class="card-text">Thể loại: <?php echo $row['category']; ?> </p>
                            <a href="GiaoDien.html" class="btn btn-primary mt-auto"> Đặt vé</a> 
                        </div>
                    </div>
                </div>
            <?php endwhile ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
         TRANG WEB PHỤC VỤ CHO HỌC PHẦN LẬP TRÌNH PHP
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
</body>
</html>
