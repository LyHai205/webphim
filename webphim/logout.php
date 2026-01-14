<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================
   XÓA TOÀN BỘ SESSION
===================== */
$_SESSION = [];

/* =====================
   HỦY SESSION
===================== */
session_destroy();

/* =====================
   XÓA COOKIE SESSION
===================== */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* =====================
   CHUYỂN VỀ TRANG LOGIN
===================== */
header("Location: login.php");
exit;
