<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';

/**
 * Send OTP email for login or forgot password.
 *
 * @param string $to_email - Receiver email
 * @param int $otp - The OTP to send
 * @param string $type - 'login' or 'forgot' (default is 'login')
 * @return bool
 */
function sendOTPEmail($to_email, $otp, $type = 'login') {
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'foodbites2024@gmail.com';         // ✅ Your Gmail
    $mail->Password = 'xtcx nlba dvet twto';             // ✅ App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('foodbites2024@gmail.com', 'GoDrive');
    $mail->addAddress($to_email);

    $mail->isHTML(true);

    if ($type === 'forgot') {
      $mail->Subject = 'GoDrive - OTP for Password Reset';
      $mail->Body = "
        <p>We received a request to reset your password.</p>
        <p>Your OTP for password reset is: <strong>$otp</strong></p>
        <p>This OTP is valid for 2 minutes. Do not share it with anyone.</p>
        <br>
        <small>If you did not request this, please ignore this email.</small>
      ";
    } else if ($type === 'registration') {
      $mail->Subject = 'GoDrive - Registration Verification';
      $mail->Body = "
        <p>Thank you for registering with GoDrive!</p>
        <p>Your OTP for account verification is: <strong>$otp</strong></p>
        <p>This OTP is valid for 2 minutes. Do not share it with anyone.</p>
        <br>
        <small>If you did not register for GoDrive, please ignore this email.</small>
      ";
    } else {
      $mail->Subject = 'GoDrive - OTP for Login Verification';
      $mail->Body = "
        <p>Your OTP for login is: <strong>$otp</strong></p>
        <p>This OTP is valid for 2 minutes. Do not share it with anyone.</p>
        <br>
        <small>If you did not try to log in, please secure your account.</small>
      ";
    }

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Mailer Error: " . $mail->ErrorInfo);
    return false;
  }
}
