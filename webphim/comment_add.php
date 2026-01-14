<?php
session_start();
include 'includes/connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Bạn chưa đăng nhập");
}

$user_id  = (int)$_SESSION['user_id'];
$movie_id = (int)($_POST['movie_id'] ?? 0);
$content  = trim($_POST['content'] ?? '');
$rating   = (int)($_POST['rating'] ?? 5);

if ($movie_id <= 0 || empty($content)) {
    die("Dữ liệu không hợp lệ");
}

$stmt = $conn->prepare("
    INSERT INTO movie_comments (movie_id, user_id, content, rating)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("iisi", $movie_id, $user_id, $content, $rating);
$stmt->execute();

header("Location: movie_detail.php?id=$movie_id");
exit;
