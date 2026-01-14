<?php
    $servername = "localhost";
    $username = "tangvanhai";
    $password = "tangvanhai123";
    $dbname = "tangvanhai_sachonline";
    
    // Kết nối database với charset utf8mb4
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    
    if(!$conn){
        die('Kết nối thất bại: '.mysqli_connect_error());
    }
    
    // Set charset để hiển thị tiếng Việt đúng
    mysqli_set_charset($conn, "utf8mb4");
?>
