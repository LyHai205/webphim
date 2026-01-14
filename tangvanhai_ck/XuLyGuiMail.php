<?php
session_start();

require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require __DIR__ . '/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$subject = $_POST['subject'] ?? '';
$notes = $_POST['notes'] ?? '';

$mail = new PHPMailer(true);

try {
    // Basic validation safeguards before using form data.
    if (!$from || !$to) {
        throw new Exception('Thiếu địa chỉ email.');
    }

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'vanson05042005@gmail.com'; 
    $mail->Password = 'yclp tlgo vudq gbpc'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->CharSet = 'UTF-8';
    $mail->setFrom($from);
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $notes;

    if (!empty($_FILES['attachment']['tmp_name'])) {
        $mail->addAttachment($_FILES['attachment']['tmp_name'], $_FILES['attachment']['name']);
    }

    $mail->send();
    $_SESSION['mail_notice'] = 'Gửi mail thành công.';
} catch (Exception $e) {
    $_SESSION['mail_notice'] = 'Lỗi khi gửi mail: ' . $mail->ErrorInfo;
} catch (\Throwable $t) {
    $_SESSION['mail_notice'] = 'Lỗi khi xử lý mail: ' . $t->getMessage();
}

header('Location: GuiMail.php');
exit;
