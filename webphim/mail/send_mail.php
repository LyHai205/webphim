<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

function sendTicketMail($toEmail, $toName, $ticket)
{
    $mail = new PHPMailer(true);

    try {
        /* ================= SMTP ================= */
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'betucinema@gmail.com';
        $mail->Password   = 'sxph sqla pihw vokg';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        /* ============ NGƯỜI GỬI / NHẬN ============ */
        $mail->setFrom('betucinema@gmail.com', '🎬 BETU CINEMA');
        $mail->addAddress($toEmail, $toName);

        /* ============ CẤU HÌNH MAIL ============ */
        $mail->isHTML(true);
        $mail->CharSet  = 'UTF-8';
        $mail->Subject = '🎟️ Vé điện tử | BETU Cinema';

        /* ============ QR CODE ============ */
        $qrData = 'BETU-TICKET-' . $ticket['order_id'];
        $qrUrl  = "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=" . urlencode($qrData);

        /* ============ NỘI DUNG ============ */
        $mail->Body = "
<!DOCTYPE html>
<html lang='vi'>
<head>
<meta charset='UTF-8'>
</head>

<body style='margin:0;padding:0;background:#0b0b0b'>
<div style='max-width:680px;margin:auto;
            background:linear-gradient(160deg,#0f0f0f,#1a1a1a);
            font-family:\"Segoe UI\",Arial;
            color:#fff;border-radius:16px;
            overflow:hidden;box-shadow:0 0 40px rgba(0,0,0,.7)'>

    <!-- HEADER -->
    <div style='padding:30px;text-align:center;
                background:radial-gradient(circle,#b71c1c,#7f0000)'>
        <h1 style='margin:0;font-size:34px;letter-spacing:2px'>BETU CINEMA</h1>
        <p style='margin:8px 0 0;font-size:15px;opacity:.9'>
            Vé điện tử | Movie E-Ticket
        </p>
    </div>

    <!-- CONTENT -->
    <div style='padding:30px'>
        <p style='font-size:16px'>
            Xin chào <b style='color:#ffcc80'>{$toName}</b>,
        </p>

        <p style='line-height:1.6;color:#ddd'>
            Giao dịch của bạn đã được <b style='color:#4caf50'>xác nhận thành công</b>.
            Đây là <b>vé điện tử</b> dùng để vào rạp xem phim tại <b>BETU Cinema</b>.
        </p>

        <!-- TICKET CARD -->
        <div style='margin:25px 0;
                    border-radius:14px;
                    background:linear-gradient(135deg,#1f1f1f,#111);
                    border:1px dashed #444;
                    padding:22px'>

            <table width='100%' style='border-collapse:collapse;font-size:15px'>
                <tr>
                    <td style='padding:8px 0;color:#bbb'>🎬 Phim</td>
                    <td style='padding:8px 0;font-weight:600'>{$ticket['movie_title']}</td>
                </tr>
                <tr>
                    <td style='padding:8px 0;color:#bbb'>⏰ Suất chiếu</td>
                    <td style='padding:8px 0'>{$ticket['show_time']}</td>
                </tr>
                <tr>
                    <td style='padding:8px 0;color:#bbb'>💺 Ghế</td>
                    <td style='padding:8px 0'>{$ticket['seats']}</td>
                </tr>
                <tr>
                    <td style='padding:8px 0;color:#bbb'>🎟️ Số vé</td>
                    <td style='padding:8px 0'>{$ticket['total_tickets']}</td>
                </tr>
                <tr>
                    <td style='padding:8px 0;color:#bbb'>🧾 Mã đơn</td>
                    <td style='padding:8px 0'>#{$ticket['order_id']}</td>
                </tr>
                <tr>
                    <td style='padding:10px 0;color:#bbb'>💰 Tổng tiền</td>
                    <td style='padding:10px 0;
                               font-size:18px;
                               color:#ff5252;
                               font-weight:bold'>
                        {$ticket['total_price']} đ
                    </td>
                </tr>
            </table>

            <!-- QR -->
            <div style='text-align:center;margin-top:25px'>
                <img src='{$qrUrl}'
                     style='border-radius:12px;
                            border:6px solid #222'>
                <p style='margin-top:10px;font-size:13px;color:#aaa'>
                    Quét QR Code tại cổng soát vé
                </p>
            </div>
        </div>

        <p style='color:#ccc'>
            Vui lòng đến rạp trước giờ chiếu <b>10–15 phút</b> để làm thủ tục.
        </p>

        <p style='margin-top:25px;font-size:16px'>
            Chúc bạn có trải nghiệm điện ảnh tuyệt vời!
        </p>
    </div>

    <!-- FOOTER -->
    <div style='background:#0d0d0d;
                padding:18px;
                text-align:center;
                font-size:13px;
                color:#777'>
        © " . date('Y') . " BETU Cinema • Vé điện tử chính thức
    </div>

</div>
</body>
</html>
";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
