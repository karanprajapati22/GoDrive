<?php
session_start();
require_once 'includes/send_mail.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $conn = new mysqli("localhost", "root", "", "godrive",3307);
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = trim($_POST['phone']);
    $license_no = trim($_POST['license_no']);
    $address = trim($_POST['address']);

    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $msg = "❌ This email is already registered.";
        $check_stmt->close();
    } else {
        $check_stmt->close();
        
        // Insert the new user
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, phone, license_no, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $fullname, $email, $password, $phone, $license_no, $address);
        
        if ($stmt->execute()) {
            $user_id = $conn->insert_id;
            
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_time'] = time();
            $_SESSION['pending_user_id'] = $user_id;
            $_SESSION['pending_email'] = $email;
            
            // Send OTP email
            if (sendOTPEmail($email, $otp, 'registration')) {
                header("Location: otp_verify.php");
                exit;
            } else {
                $msg = "Registration successful but failed to send OTP. Please contact support.";
            }
        } else {
            $msg = "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - GoDrive</title>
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
    .register-card {
      background: rgba(255,255,255, 0.97);
      margin-top: 30px;
      padding: 2.7rem 2rem 2rem 2rem;
      border-radius: 17px;
      box-shadow: 0 9px 36px 3px #29b2fa1c;
      max-width: 430px;
      width: 98vw;
      position: relative;
      backdrop-filter: blur(5px);
      border: 1.5px solid #e0f1ff;
    }
    .register-logo {
      width: 60px; height:60px; border-radius:12px;
      background: linear-gradient(120deg, #48c7fa 65%, #e2f3fc 110%);
      box-shadow:0 3px 12px #7bdeff18;
      display:flex;align-items:center;justify-content:center;
      margin: -48px auto 10px auto;
    }
    .register-logo img {
      width: 38px; height:38px; object-fit:contain; filter:drop-shadow(0 1px 1px #62e6ef2a);
      border-radius:8px;
    }
    .register-card h2 {
      text-align: center;
      font-weight: 700;
      color: #1a87d6;
      margin-bottom: 24px;
      letter-spacing:.01em;
    }
    .form-control {
      border-radius: 9px;
      font-size: 1.08em;
      min-height: 44px;
    }
    .form-control:focus{ border-color: #71bbe5; box-shadow:0 0 0 .09em #14c8ffd7;}
    .btn-primary {
      width: 100%;
      border-radius: 10px;
      font-weight: 600;
      background: linear-gradient(94deg, #1eace2 60%, #7dc5fc 100%);
      border: none;
      font-size: 1.09em;
      letter-spacing: .01em;
      transition:background 0.18s;
      margin-top: 2px;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #118def 65%, #53c5ee 100%);
    }
    .links {
      margin-top: 20px;
      text-align: center;
      font-size: 1.05em;
      opacity:.98;
    }
    .links a {
      color: #138bd6;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.14s;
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
      transition: background 0.13s;
    }
    .alert-danger {
      font-size: 1em;
      border-radius:8px;
      margin-bottom: 13px;
    }
    .show-pwd-btn {
      padding-left: .7em; padding-right: .7em;
    }
    @media (max-width:500px){
      .register-card{padding:1.5rem .7rem .3rem .7rem;}
    }
  </style>
</head>
<body>
<div class="register-card">
  <div class="register-logo">
    <img src="car_uploads/img/logo.png" alt="GoDrive Logo">
  </div>
  <h2>Create your GoDrive account</h2>
  <?php if (isset($msg)) : ?>
    <!-- <div class="alert alert-danger text-center"><i class="bi bi-x-circle-fill me-1"></i><?= htmlspecialchars($msg) ?></div> -->
  <?php endif; ?>
  <form method="POST" autocomplete="off">
    <div class="mb-3">
      <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="mb-3 input-group">
      <input type="password" name="password" id="pwd" class="form-control" placeholder="Password" required>
      <button class="input-group-text show-pwd-btn" type="button" tabindex="-1" onclick="togglePwd()">
        <i class="bi bi-eye-slash" id="togglePwdIcon"></i>
      </button>
    </div>
    <div class="mb-3">
      <input type="text" name="phone" class="form-control" placeholder="Phone" required pattern="[0-9]{10,}">
    </div>
    <div class="mb-3">
      <input type="text" name="license_no" class="form-control" placeholder="License Number" required>
    </div>
    <div class="mb-3">
      <textarea name="address" class="form-control" placeholder="Address" rows="3" required></textarea>
    </div>
    <button type="submit" name="register" class="btn btn-primary">Register</button>
  </form>
  <div class="links mt-3">
    <p><a href="user_login.php">Already have an account? Login</a></p>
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
