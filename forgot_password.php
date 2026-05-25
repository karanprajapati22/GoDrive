<?php
session_start();
require_once 'includes/send_mail.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $conn = new mysqli("localhost", "root", "", "godrive",3307);
  if ($conn->connect_error) die("DB Connection failed");

  $email = $_POST['email'];
  $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

  if ($result && $result->num_rows > 0) {
    $otp = rand(100000, 999999);
    $_SESSION['reset_email'] = $email;
    $_SESSION['reset_otp'] = $otp;
    $_SESSION['reset_time'] = time();

    if (sendOTPEmail($email, $otp, 'reset')) {
      header("Location: verify_reset_otp.php");
      exit;
    } else {
      $msg = "❌ Failed to send OTP. Try again.";
    }
  } else {
    $msg = "❌ Email not registered.";
  }

  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f7f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .btn-primary {
      background-color: #0d6efd;
    }
  </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center vh-100">
  <div class="card p-4" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-3">
      <h3 class="text-primary">🔐 Forgot Password</h3>
      <p class="text-muted">Enter your email to receive OTP</p>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-warning"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Send OTP</button>
    </form>

    <div class="text-center mt-3">
      <a href="user_login.php" class="text-decoration-none text-secondary">← Back to Login</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
