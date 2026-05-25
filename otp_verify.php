<?php
session_start();
require_once 'includes/send_mail.php';

if (!isset($_SESSION['pending_user_id'])) {
    header("Location: user_login.php");
    exit;
}

$msg = "";

// Resend OTP
if (isset($_POST['resend'])) {
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_time'] = time();

    if (sendOTPEmail($_SESSION['pending_email'], $otp)) {
        $msg = "OTP resent successfully!";
    } else {
        $msg = "Failed to resend OTP.";
    }
}

// Verify OTP
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verify'])) {
    $entered_otp = $_POST['otp'];
    $current_time = time();
    $sent_time = $_SESSION['otp_time'];

    if ($current_time - $sent_time > 120) {
        $msg = "OTP expired! Please click resend.";
    } elseif ($entered_otp == $_SESSION['otp']) {
        // Connect to database to get user details
        $conn = new mysqli("localhost", "root", "", "godrive", 3307);
        if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
        
        $user_id = $_SESSION['pending_user_id'];
        $stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];
        }
        
        $stmt->close();
        $conn->close();
        
        unset($_SESSION['otp'], $_SESSION['pending_user_id'], $_SESSION['otp_time'], $_SESSION['pending_email']);
        header("Location: home.php");
        exit;
    } else {
        $msg = "Invalid OTP!";
    }
}

$remaining_time = 120 - (time() - $_SESSION['otp_time']);
$remaining_time = max($remaining_time, 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OTP Verification - GoDrive</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(to right, #56CCF2, #2F80ED);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .otp-card {
      background: #fff;
      padding: 30px 25px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 450px;
      width: 100%;
    }
    .otp-card h3 {
      font-weight: 600;
      color: #2F80ED;
      margin-bottom: 10px;
      text-align: center;
    }
    .otp-card p {
      text-align: center;
      font-size: 15px;
      color: #555;
    }
    .timer {
      text-align: center;
      font-size: 15px;
      color: #dc3545;
      margin-bottom: 20px;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-primary {
      background-color: #2F80ED;
      border: none;
      border-radius: 10px;
    }
    .btn-primary:hover {
      background-color: #1c6fd0;
    }
    .btn-outline-secondary {
      border-radius: 10px;
    }
  </style>
</head>
<body>

<div class="otp-card">
  <h3>OTP Verification</h3>
  <p>OTP sent to <strong><?= $_SESSION['pending_email'] ?></strong></p>

  <?php if ($msg): ?>
    <div class="alert alert-info text-center py-2"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="timer">
    OTP expires in <span id="countdown">02:00</span>
  </div>

  <form method="POST" id="otpForm">
    <div class="mb-3">
      <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
    </div>
    <button type="submit" name="verify" id="verifyBtn" class="btn btn-primary w-100 mb-2">Verify OTP</button>
  </form>

  <form method="POST">
    <button type="submit" name="resend" class="btn btn-outline-secondary w-100">Resend OTP</button>
  </form>
</div>

<script>
  let remaining = <?= $remaining_time ?>;
  const countdown = document.getElementById("countdown");
  const verifyBtn = document.getElementById("verifyBtn");

  function updateTimer() {
    let minutes = Math.floor(remaining / 60);
    let seconds = remaining % 60;
    countdown.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    if (remaining <= 0) {
      clearInterval(timer);
      countdown.textContent = "Expired";
      verifyBtn.disabled = true;
      verifyBtn.textContent = "OTP Expired";
    }
    remaining--;
  }

  const timer = setInterval(updateTimer, 1000);
  updateTimer();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
