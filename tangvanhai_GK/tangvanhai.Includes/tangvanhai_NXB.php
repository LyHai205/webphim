<ul class="list-group">
    <li class="list-group-item active" style="font-weight:bold; text-align:center">SÁCH THEO NHÀ XUẤT BẢN</li>
    <?php
      $sql="SELECT MaNXB, TenNXB FROM nhaxuatban";
      $result = mysqli_query($conn,$sql);
      while($row = mysqli_fetch_assoc($result))
      {
        echo '<a href="sachtheonhaxuatban.php?id='.$row['MaNXB'].'" class="list-group-item">'.htmlspecialchars($row['TenNXB']).'</a>';
      }
    ?>
</ul>