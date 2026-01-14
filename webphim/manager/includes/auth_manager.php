<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Không phải MANAGER
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    http_response_code(403);
    die("Bạn không có quyền truy cập khu vực Manager");
}
