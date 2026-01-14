<?php
session_start();
// Xóa tất cả session variables
$_SESSION = array();

// Xóa session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Chuyển hướng về trang chủ
header('Location: /tangvanhai_ck/index.php');
exit();
?>
