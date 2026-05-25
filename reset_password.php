<?php
session_start();
$msg = "";

if (!isset($_SESSION['otp_verified']) || !$_SESSION['reset_email']) {
  header("Location: forgot_password.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $password = $_POST['password'];
  $confirm = $_POST['confirm'];

  if ($password !== $confirm) {
    $msg = "❗Passwords do not match.";
  } else {
    $conn = new mysqli("localhost", "root", "", "godrive",3307);
    if ($conn->connect_error) die("DB connection error");

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $email = $_SESSION['reset_email'];

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
    $stmt->bind_param("ss", $hash, $email);

    if ($stmt->execute()) {
      session_unset();
      session_destroy();
      header("Location: user_login.php?reset=success");
      exit;
    } else {
      $msg = "❌ Failed to reset password.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password - GoDrive</title>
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
      <h4 class="text-success">🔐 Reset Your Password</h4>
      <p class="text-muted">Enter and confirm your new password below.</p>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-danger"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm" class="form-control" placeholder="Re-enter new password" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Reset Password</button>
    </form>

    <div class="text-center mt-3">
      <a href="user_login.php" class="text-decoration-none text-secondary">← Back to Login</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
