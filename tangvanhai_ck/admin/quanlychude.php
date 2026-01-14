<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../tangvanhai.Includes/tangvanhai_connectdb.inc';

if (!isset($conn) || !$conn) {
    echo json_encode(['code' => 0, 'message' => 'Database connection not available']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// GET actions
if ($method === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
    case 'getall': {
        $pageSize = isset($_GET['pageSize']) ? max(1, intval($_GET['pageSize'])) : 10;
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * $pageSize;

        $sql = "SELECT MaCD, TenChuDe FROM ChuDe LIMIT $offset, $pageSize";
        $result = mysqli_query($conn, $sql);
        $dsCD = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $dsCD[] = $row;
            }
            mysqli_free_result($result);
        }

        $resultCount = mysqli_query($conn, "SELECT COUNT(*) AS totalItems FROM ChuDe");
        $countRow = $resultCount ? mysqli_fetch_assoc($resultCount) : ['totalItems' => 0];
        if ($resultCount) {
            mysqli_free_result($resultCount);
        }

        echo json_encode([
            'code' => 1,
            'dsCD' => $dsCD,
            'totalItems' => intval($countRow['totalItems'] ?? 0)
        ]);
        exit;
    }
    case 'get': {
        $maCD = isset($_GET['MaCD']) ? intval($_GET['MaCD']) : 0;
        if ($maCD <= 0) {
            echo json_encode(['code' => 0, 'message' => 'MaCD is required']);
            exit;
        }
        $sql = "SELECT MaCD, TenChuDe FROM ChuDe WHERE MaCD = $maCD";
        $result = mysqli_query($conn, $sql);
        $cd = $result ? mysqli_fetch_assoc($result) : null;
        if ($result) {
            mysqli_free_result($result);
        }
        echo json_encode(['code' => 1, 'cd' => $cd]);
        exit;
    }
    default: {
        echo json_encode(['code' => 0, 'message' => 'Unknown action']);
        exit;
    }
}
}

// POST actions: create/update/delete
if ($method === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    switch ($action) {
        case 'create': {
            $ten = trim($_POST['TenChuDe'] ?? '');
            if ($ten === '') {
                echo json_encode(['code' => 0, 'message' => 'Tên chủ đề không được trống']);
                exit;
            }
            $stmt = mysqli_prepare($conn, 'INSERT INTO ChuDe (TenChuDe) VALUES (?)');
            if (!$stmt) {
                echo json_encode(['code' => 0, 'message' => 'Không thể tạo prepared statement']);
                exit;
            }
            mysqli_stmt_bind_param($stmt, 's', $ten);
            $ok = mysqli_stmt_execute($stmt);
            $id = $ok ? mysqli_insert_id($conn) : 0;
            mysqli_stmt_close($stmt);
            echo json_encode(['code' => $ok ? 1 : 0, 'id' => $id, 'message' => $ok ? 'Đã thêm chủ đề' : 'Thêm chủ đề thất bại']);
            exit;
        }
        case 'update': {
            $ma = intval($_POST['MaCD'] ?? 0);
            $ten = trim($_POST['TenChuDe'] ?? '');
            if ($ma <= 0 || $ten === '') {
                echo json_encode(['code' => 0, 'message' => 'Thiếu MaCD hoặc tên chủ đề']);
                exit;
            }
            $stmt = mysqli_prepare($conn, 'UPDATE ChuDe SET TenChuDe = ? WHERE MaCD = ?');
            if (!$stmt) {
                echo json_encode(['code' => 0, 'message' => 'Không thể tạo prepared statement']);
                exit;
            }
            mysqli_stmt_bind_param($stmt, 'si', $ten, $ma);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            echo json_encode(['code' => $ok ? 1 : 0, 'message' => $ok ? 'Đã cập nhật chủ đề' : 'Cập nhật thất bại']);
            exit;
        }
        case 'delete': {
            $ma = intval($_POST['MaCD'] ?? 0);
            if ($ma <= 0) {
                echo json_encode(['code' => 0, 'message' => 'Thiếu MaCD']);
                exit;
            }
            $stmt = mysqli_prepare($conn, 'DELETE FROM ChuDe WHERE MaCD = ?');
            if (!$stmt) {
                echo json_encode(['code' => 0, 'message' => 'Không thể tạo prepared statement']);
                exit;
            }
            mysqli_stmt_bind_param($stmt, 'i', $ma);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            echo json_encode(['code' => $ok ? 1 : 0, 'message' => $ok ? 'Đã xóa chủ đề' : 'Xóa thất bại']);
            exit;
        }
        default: {
            echo json_encode(['code' => 0, 'message' => 'Unknown POST action']);
            exit;
        }
    }
}

// If none matched
echo json_encode(['code' => 0, 'message' => 'Invalid request']);
exit;
