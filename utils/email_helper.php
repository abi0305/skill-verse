<?php
// utils/email_helper.php
// Email helper using PHPMailer (installed via Composer).

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send OTP email.
 *
 * @param string $toEmail Recipient email address.
 * @param int|null $providedOtp Optional OTP. If null, a random 6‑digit OTP is generated.
 * @return array ['success'=>bool, 'otp'=>int|null, 'error'=>string|null]
 */
function sendOtpEmail(string $toEmail, ?int $providedOtp = null): array
{
    // Use supplied OTP (for backward compatibility) or generate a new one.
    $otp = $providedOtp ?? random_int(100000, 999999);

    $mail = new PHPMailer(true);

    try {

        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // CHANGE THESE
        $mail->Username = 'abi822025@gmail.com';
        $mail->Password = 'foav teef ekfj qxvz';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender
        $mail->setFrom('abi822025@gmail.com', 'Skill Verse');

        // Receiver
        $mail->addAddress($toEmail);

        // Email Content
        $mail->isHTML(true);

        $mail->Subject = 'Email Verification OTP';
        $mail->Body = "<div style='font-family:Arial;padding:20px'>
            <h2>Skill Verse</h2>
            <p>Hello,</p>
            <p>Your One Time Password (OTP) is:</p>
            <h1 style='color:#0d6efd;'>{$otp}</h1>
            <p>This OTP is valid for <b>10 minutes</b>.</p>
            <p>If you didn't request this verification, please ignore this email.</p>
            <br>
            <b>Thank You</b><br>Skill Verse Team
        </div>";

        $mail->send();
        return ['success' => true, 'otp' => $otp, 'error' => null];
    } catch (Exception $e) {
        // Log error for debugging purposes.
        $logFile = __DIR__ . '/../otp_log.txt';
        file_put_contents($logFile, "[{$toEmail}] Mail error: " . $e->getMessage() . "\n", FILE_APPEND);
        return ['success' => false, 'otp' => null, 'error' => $e->getMessage()];
    }
}
?>