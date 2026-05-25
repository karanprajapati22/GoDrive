<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'includes/PHPMailer/PHPMailer.php';
require 'includes/PHPMailer/SMTP.php';
require 'includes/PHPMailer/Exception.php';

// 📧 Function to send invoice email
function sendInvoiceEmail($to_email, $name, $invoice_html) {
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'foodbites2024@gmail.com'; // ✅ Your Gmail
    $mail->Password   = 'xtcx nlba dvet twto';     // ✅ App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('foodbites2024@gmail.com', 'GoDrive Rentals');
    $mail->addAddress($to_email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Your Car Booking Invoice - GoDrive';
    $mail->Body    = $invoice_html;
    $mail->AltBody = 'Thank you for your booking. Please view the invoice in HTML mode.';

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Invoice Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}

// 🔐 Function to send OTP email
function sendOTPEmail($to_email, $otp) {
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'foodbites2024@gmail.com';
    $mail->Password   = 'xtcx nlba dvet twto';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('foodbites2024@gmail.com', 'GoDrive OTP Service');
    $mail->addAddress($to_email);

    $mail->isHTML(true);
    $mail->Subject = 'Your OTP for Login - GoDrive';
    $mail->Body    = "
      <h3>GoDrive Login OTP</h3>
      <p>Hello,</p>
      <p>Your OTP for login is:</p>
      <h2 style='color:green;'>$otp</h2>
      <p>This OTP is valid for 5 minutes.</p>
      <br>
      <small>If you didn’t request this, please ignore this email.</small>
    ";
    $mail->AltBody = "Your GoDrive login OTP is: $otp";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("OTP Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}
