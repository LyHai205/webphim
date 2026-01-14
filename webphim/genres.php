<?php
include "includes/connect.php";

// =========================
// XÓA
// =========================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM genres WHERE id = $id");
    header("Location: genres.php");
    exit;
}

// =========================
// THÊM
// =========================
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO genres(name) VALUES('$name')");
    header("Location: genres.php");
    exit;
}

// =========================
// SỬA
// =========================
$editData = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM genres WHERE id = $id")
    );
}

if (isset($_POST['update'])) {
    $id   = $_POST['id'];
    $name = $_POST['name'];

    mysqli_query($conn, "UPDATE genres SET name='$name' WHERE id=$id");
    header("Location: genres.php");
    exit;
}

// =========================
// LẤY DANH SÁCH GENRES
// =========================
$genres = mysqli_query($conn, "SELECT * FROM genres ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quản lý thể loại</title>
    
</head>
<body>

<h2>Quản lý thể loại (1 file duy nhất)</h2>

<!-- ========================= -->
<!-- FORM THÊM / SỬA -->
<!-- ========================= -->
<div class="form-box">
    <?php if ($editData): ?>
        <h3>Sửa thể loại</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            Tên thể loại:
            <input type="text" name="name" value="<?= $editData['name'] ?>" required>
            <br><br>
            <button type="submit" name="update">Cập nhật</button>
            <a href="genres.php">Hủy</a>
        </form>
    <?php else: ?>
        <h3>Thêm thể loại</h3>
        <form method="POST">
            Tên thể loại:
            <input type="text" name="name" required>
            <br><br>
            <button type="submit" name="add">Thêm</button>
        </form>
    <?php endif; ?>
</div>

<br><hr><br>

<!-- ========================= -->
<!-- BẢNG DANH SÁCH -->
<!-- ========================= -->
<table>
    <tr>
        <th>ID</th>
        <th>Tên thể loại</th>
        <th>Hành động</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($genres)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td>
                <a href="genres.php?edit=<?= $row['id'] ?>">Sửa</a> |
                <a href="genres.php?delete=<?= $row['id'] ?>" 
                    onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

