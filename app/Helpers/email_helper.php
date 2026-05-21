<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_email($to, $subject, $message, $attachment = null, $from_email = 'sunny.bisht@signtific.co.in', $from_name = 'AtootPly')
{
    require_once APPPATH . 'Libraries/PHPMailer/src/Exception.php';
    require_once APPPATH . 'Libraries/PHPMailer/src/PHPMailer.php';
    require_once APPPATH . 'Libraries/PHPMailer/src/SMTP.php';

    //require_once APPPATH . 'vendor/autoload.php';

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sunny.bisht@signtific.co.in';
        $mail->Password = 'wbokhenbphsbjrmr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($to);

        // Encoding and format
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->Subject = $subject;
        $mail->Body = $message;

        if ($attachment && file_exists($attachment)) {
            $mail->addAttachment($attachment);
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        log_message('error', 'Mailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}
