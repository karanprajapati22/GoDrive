<?php
session_start();
require_once 'includes/send_mail.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $conn = new mysqli("localhost", "root", "", "godrive",3307);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultUser = $stmt->get_result();
    $user = $resultUser->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $otp = rand(100000, 999999);
        $_SESSION['pending_user_id'] = $user['id'];
        $_SESSION['pending_email'] = $user['email'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_time'] = time();

        if (sendOTPEmail($user['email'], $otp, 'login')) {
            header("Location: otp_verify.php");
            exit;
        } else {
            $msg = "⚠️ Failed to send OTP. Please try again.";
        }
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultAdmin = $stmt->get_result();
        $admin = $resultAdmin->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin/admin_dashboard.php");
            exit;
        } else {
            $msg = "❌ Invalid email or password.";
        }
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - GoDrive</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(107deg, #e6f3fa 55%, #88d2fe 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow-x: hidden;
      padding:0;
    }
    .login-card {
      background: rgba(255,255,255, 0.97);
      margin-top: 40px;
      padding: 2.8rem 2rem 2.2rem 2rem;
      border-radius: 17px;
      box-shadow: 0 9px 36px 3px #29b2fa1c;
      max-width: 380px;
      width: 98vw;
      position: relative;
      backdrop-filter: blur(6px);
      border: 1.5px solid #e0f1ff;
    }
    .login-logo {
      width: 64px;
      height: 64px;
      border-radius: 13px;
      background: linear-gradient(120deg, #48c7fa 65%, #e2f3fc 110%);
      box-shadow:0 3px 15px #4dccee22;
      display:flex;align-items:center;justify-content:center;
      margin: -53px auto 12px auto;
      transition:box-shadow 0.2s;
    }
    .login-logo img {
      width: 44px; height:44px; object-fit:contain; filter:drop-shadow(0 1px 1px #6beafd3c);
      border-radius:8px;
    }
    .login-card h2 {
      text-align: center;
      font-weight: 700;
      margin-bottom: 22px;
      color: #1a87d6;
      letter-spacing: .01em;
      font-size: 1.54em;
    }
    .form-control {
      border-radius: 9px;
      font-size: 1.08em;
      min-height: 46px;
    }
    .form-control:focus{ border-color: #71bbe5; box-shadow:0 0 0 .1em #14c8ffd7; }
    .btn-primary {
      width: 100%;
      border-radius: 10px;
      font-weight: 600;
      background: linear-gradient(93deg, #28bbfd 60%, #7ed1fc 100%);
      border: none;
      font-size: 1.09em;
      letter-spacing: .01em;
      transition:background 0.16s;
    }
    .btn-primary:hover {
      background: linear-gradient(93deg, #118def 60%, #5ecef8 100%);
    }
    .links {
      margin-top: 20px;
      text-align: center;
      font-size: 1.05em;
      opacity:.95;
    }
    .links a {
      color: #138bd6;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.13s;
    }
    .links a:hover {
      color: #2daee6;
      text-decoration: underline;
    }
    .input-group-text {
      background: #f4f8fe;
      border-radius: 0 9px 9px 0;
      border: none;
      color:#51bbec;
      font-size:1.24em;
      cursor: pointer;
      transition: background 0.1s;
    }
    .alert-success, .alert-danger {
      font-size: 1em;
      border-radius:8px;
      margin-bottom: 15px;
    }
    .show-pwd-btn {
      padding-left: .7em; padding-right: .7em;
    }
    @media (max-width:500px){
      .login-card{padding:1.4rem .6rem .8rem .6rem;}
    }
  </style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <!-- Optional logo. Make sure to have car_uploads/img/logo.png or change as needed -->
    <img src="car_uploads/img/logo.png" alt="GoDrive Logo">
  </div>
  <h2>Sign in to GoDrive</h2>

  <?php if (isset($_GET['registered']) && $_GET['registered'] == 'success') : ?>
    <div class="alert alert-success"><i class="bi bi-check-circle-fill me-1"></i> Registration successful! Please login.</div>
  <?php endif; ?>

  <?php if (!empty($msg)) : ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    </div>
    <div class="mb-3 input-group">
      <input type="password" name="password" id="pwd" class="form-control" placeholder="Password" required>
      <button class="input-group-text show-pwd-btn" type="button" tabindex="-1" onclick="togglePwd()">
        <i class="bi bi-eye-slash" id="togglePwdIcon"></i>
      </button>
    </div>
    <button type="submit" name="login" class="btn btn-primary mt-2">Login</button>
  </form>

  <div class="links mt-2">
    <p><a href="user_register.php">Don't have an account? Register</a></p>
    <p><a href="forgot_password.php">Forgot Password?</a></p>
  </div>
</div>
<script>
function togglePwd() {
    const pwd = document.getElementById('pwd');
    const icon = document.getElementById('togglePwdIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        pwd.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
}
</script>
</body>
</html>
