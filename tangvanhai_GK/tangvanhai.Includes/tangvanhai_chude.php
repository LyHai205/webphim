<ul class="list-group">
    <li class="list-group-item active" style="font-weight:bold; text-align:center">SÁCH THEO CHỦ ĐỀ</li>
    <?php
      $sql="SELECT MaCD, TenChuDe FROM chude ORDER BY TenChuDe";
      $result = mysqli_query($conn,$sql);
      while($row = mysqli_fetch_assoc($result))
      {
        echo '<a href="/Tangvanhai_GK/sachtheochude.php?id='.$row['MaCD'].'" class="list-group-item">'.htmlspecialchars($row['TenChuDe']).'</a>';
      }
    ?>
</ul>