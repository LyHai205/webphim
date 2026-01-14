
<nav class="navbar navbar-inverse"> <!--navbar-fixed-top-->
  <div class="container"> 
    
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar1" aria-expanded="false"> 
      	<span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
        <span class="icon-bar"></span> 
      </button>  
      <a class="navbar-brand" href="/tangvanhai_GK/index.php">Sách Online</a>
      </div>
    
    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="navbar1">
      <ul class="nav navbar-nav">
        <li class="active"><a href="/tangvanhai_GK/index.php">TRANG CHỦ</a> </li>
        
        <li><a href="/tangvanhai_GK/gioithieu.php">GIỚI THIỆU</a> </li>
        <li><a href="/tangvanhai_GK/lienhe.php">LIÊN HỆ</a> </li>
        <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">SÁCH THEO CHỦ ĐỀ<span class="caret"></span></a>
          <ul class="dropdown-menu">
            <?php
              $sql_cd = "SELECT MaCD, TenChuDe FROM chude ORDER BY TenChuDe";
              $result_cd = mysqli_query($conn, $sql_cd);
              $count_cd = 0;
              while($row_cd = mysqli_fetch_assoc($result_cd)) {
                if ($count_cd > 0) {
                  echo '<li role="separator" class="divider"></li>';
                }
                echo '<li><a href="/tangvanhai_GK/sachtheochude.php?id='.$row_cd['MaCD'].'">'.htmlspecialchars($row_cd['TenChuDe']).'</a></li>';
                $count_cd++;
              }
            ?>
          </ul>
        </li>
         <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false" aria-haspopup="true">SÁCH THEO NHÀ XUẤT BẢN<span class="caret"></span></a>
          <ul class="dropdown-menu">
            <?php
              $sql_nxb = "SELECT MaNXB, TenNXB FROM nhaxuatban ORDER BY TenNXB";
              $result_nxb = mysqli_query($conn, $sql_nxb);
              $count_nxb = 0;
              while($row_nxb = mysqli_fetch_assoc($result_nxb)) {
                if ($count_nxb > 0) {
                  echo '<li role="separator" class="divider"></li>';
                }
                echo '<li><a href="/tangvanhai_GK/sachtheonhaxuatban.php?id='.$row_nxb['MaNXB'].'">'.htmlspecialchars($row_nxb['TenNXB']).'</a></li>';
                $count_nxb++;
              }
            ?>
          </ul>
        </li>
        <ul class="nav navbar-nav navbar-right">
          <?php if (isset($_SESSION['UserName'])): ?>
            <li class='dropdown'> 
              <a href='#' class='dropdown-toggle' data-toggle='dropdown' role='button' aria-expanded='false' aria-haspopup='true' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 8px 15px; margin-top: 8px; color: white;'>
                <span class='glyphicon glyphicon-user' style='background: white; color: #667eea; padding: 5px; border-radius: 50%; margin-right: 5px;'></span> 
                <strong><?php echo htmlspecialchars($_SESSION['UserName']); ?></strong> 
                <span class="caret"></span>
              </a>
              <ul class='dropdown-menu' style='border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border: none; margin-top: 8px;'>
                <li style='padding: 5px 0;'>
                  <a href='/tangvanhai_GK/nguoidung.php' style='padding: 10px 20px; transition: all 0.3s;'>
                    <span class='glyphicon glyphicon-cog' style='color: #667eea; margin-right: 8px;'></span> 
                    <span style='font-weight: 500;'>Tài khoản của tôi</span>
                  </a>
                </li>
                <li role='separator' class='divider' style='margin: 5px 0;'></li>
                <li style='padding: 5px 0;'>
                  <a href='/tangvanhai_GK/logout.php' style='padding: 10px 20px; transition: all 0.3s;'>
                    <span class='glyphicon glyphicon-log-out' style='color: #e74c3c; margin-right: 8px;'></span> 
                    <span style='font-weight: 500;'>Đăng xuất</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php else: ?>
            <li class='dropdown'> 
              <a href='#' class='dropdown-toggle' data-toggle='dropdown' role='button' aria-expanded='false' aria-haspopup='true' style='border: 2px solid #667eea; border-radius: 20px; padding: 8px 15px; margin-top: 8px; color: #667eea; background: transparent; font-weight: 600;'>
                <span class='glyphicon glyphicon-user' style='margin-right: 5px;'></span>     
                Người dùng <span class="caret"></span>
              </a>
              <ul class='dropdown-menu' style='border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border: none; margin-top: 8px;'>
                <li style='padding: 5px 0;'>
                  <a href='/tangvanhai_GK/dangky.php' style='padding: 10px 20px; transition: all 0.3s;'>
                    <span class='glyphicon glyphicon-user' style='color: #667eea; margin-right: 8px;'></span> 
                    <span style='font-weight: 500;'>Đăng ký</span>
                  </a>
                </li>
                <li role='separator' class='divider' style='margin: 5px 0;'></li>
                <li style='padding: 5px 0;'>
                  <a href='/tangvanhai_GK/dangnhap.php' style='padding: 10px 20px; transition: all 0.3s;'>
                    <span class='glyphicon glyphicon-log-in' style='color: #27ae60; margin-right: 8px;'></span> 
                    <span style='font-weight: 500;'>Đăng nhập</span>
                  </a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
         <li>
            <a href="/tangvanhai_GK/giohang.php">
                <span class="glyphicon glyphicon-shopping-cart"></span> 
                Giỏ hàng 
                <?php 
                $soLuongGio = 0;
                if (isset($_SESSION['giohang'])) {
                    foreach ($_SESSION['giohang'] as $item) {
                        $soLuongGio += $item['soluong'];
                    }
                }
                ?>
                <span class="badge" style="background-color:#d9534f;"><?php echo $soLuongGio; ?></span>
            </a>
         </li>
	  </ul>
        <ul>
      </ul>
      <form class="navbar-form navbar-right" role="search" action="/tangvanhai_GK/HoVaTenSearch.php" method="get">
        <div class="form-group">
          <input type="text" name="strSearch" class="form-control" placeholder="Tìm kiếm" value="<?php echo isset($_GET['strSearch']) ? htmlspecialchars($_GET['strSearch']) : ''; ?>">
        </div>
        <button type="submit" class="btn btn-default">Tìm</button>
      </form>
      
    </div>
    <!-- /.navbar-collapse --> 
  </div>
  <!-- /.container--> 
</nav>

