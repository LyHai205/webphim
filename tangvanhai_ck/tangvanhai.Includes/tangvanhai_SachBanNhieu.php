<div style="min-width:1200px; max-width:1200px; margin:auto;">

<ul class="list-group" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:15px; padding:0; list-style:none;">
    <li class="list-group-item active" 
        style="grid-column: span 2; text-align:center; font-weight:bold; margin-bottom:15px;">
        SÁCH BÁN NHIỀU
    </li>

    <?php
     
        $sql = "SELECT MaSach, TenSach, MoTa, AnhBia, SoLuongBan
                FROM sach 
                ORDER BY SoLuongBan DESC 
                LIMIT 10";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result))
{
    echo '
    <a href="Chitietsach.php?id='.$row['MaSach'].'" class="list-group-item" 
       style="display:flex; align-items:flex-start; padding:15px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); text-decoration:none; color:inherit;">
       
        <!-- Ảnh bìa -->
        <div style="flex:0 0 120px; margin-right:15px;">
            <img src="Images/'.htmlspecialchars($row['AnhBia']).'" alt="'.htmlspecialchars($row['TenSach']).'" 
                 style="width:120px; height:160px; object-fit:cover; border-radius:6px;">
        </div>
        
        <!-- Thông tin sách -->
        <div style="flex:1 1 auto; min-width:200px;">
            <h4 style="margin-top:0; margin-bottom:8px; font-weight:bold; font-size:18px;">
                '.htmlspecialchars($row['TenSach']).'
            </h4>
            <p style="margin:0 0 10px; color:#555; font-size:14px; line-height:1.4; max-height:56px; overflow:hidden;">
                '.htmlspecialchars(substr($row['MoTa'], 0, 100)).'...
            </p>
            <span style="font-weight:bold; color:#007bff;">Đã bán: '.$row['SoLuongBan'].'</span>
        </div>
    </a>
    ';
}
    ?>
</ul>
