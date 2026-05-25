<?php
session_start();
$msg = "";

if (!isset($_SESSION['reset_email'])) {
  header("Location: forgot_password.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $entered_otp = $_POST['otp'];
  $actual_otp = $_SESSION['reset_otp'];
  $otp_time = $_SESSION['reset_time'];

  if (time() - $otp_time > 120) {
    $msg = "⏰ OTP expired. Please go back and request again.";
  } elseif ($entered_otp == $actual_otp) {
    $_SESSION['otp_verified'] = true;
    header("Location: reset_password.php");
    exit;
  } else {
    $msg = "❌ Incorrect OTP. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify OTP - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .btn-success {
      background-color: #198754;
    }
  </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center vh-100">
  <div class="card p-4" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-3">
      <h4 class="text-success">🔑 Verify OTP</h4>
      <p class="text-muted">Enter the OTP sent to <strong><?= htmlspecialchars($_SESSION['reset_email']) ?></strong></p>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-warning"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">OTP Code</label>
        <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Verify OTP</button>
    </form>

    <div class="text-center mt-3">
      <a href="forgot_password.php" class="text-decoration-none text-secondary">← Back to Forgot Password</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
