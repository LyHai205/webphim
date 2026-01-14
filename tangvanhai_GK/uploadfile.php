<?php
session_start();

require 'tangvanhai.Includes/tangvanhai_connectdb.inc';

$title = 'Upload file';
$message = '';
$messageClass = 'alert-info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] === UPLOAD_ERR_NO_FILE) {
        $message = 'Please choose a file to upload.';
        $messageClass = 'alert-warning';
    } else {
        $file = $_FILES['userfile'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $message = 'Upload failed. Please try again.';
            $messageClass = 'alert-danger';
        } else {
            $maxSize = 5 * 1024 * 1024; // 5MB cap
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

            if ($file['size'] > $maxSize) {
                $message = 'File is too large. Please keep it under 5MB.';
                $messageClass = 'alert-danger';
            } else {
                $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if (!in_array($extension, $allowedExtensions, true)) {
                    $message = 'Unsupported file type. Allowed: JPG, JPEG, PNG, GIF, PDF.';
                    $messageClass = 'alert-danger';
                } else {
                    $uploadDir = __DIR__ . '/tangvanhai/uploads';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $safeBaseName = preg_replace('/[^a-zA-Z0-9-_]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
                    $targetName = $safeBaseName !== '' ? $safeBaseName : 'file';
                    $targetName .= '_' . time() . '.' . $extension;
                    $targetPath = $uploadDir . '/' . $targetName;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $message = 'File ' . htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8') . ' uploaded successfully.';
                        $messageClass = 'alert-success';
                    } else {
                        $message = 'There was a problem saving your file.';
                        $messageClass = 'alert-danger';
                    }
                }
            }
        }
    }
}

ob_start();
?>

<div class="row">
    <div class="col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Upload file</h3>
            </div>
            <div class="panel-body">
                <?php if ($message !== ''): ?>
                    <div class="alert <?php echo $messageClass; ?>" role="alert">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="post" action="uploadfile.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="userfile">Choose a file</label>
                        <input type="file" id="userfile" name="userfile" class="form-control" required />
                        <p class="help-block">Accepted types: JPG, JPEG, PNG, GIF, PDF. Max size 5MB.</p>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'tangvanhai.Includes/tangvanhai_layout.php';
?>