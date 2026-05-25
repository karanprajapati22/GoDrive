<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $message = $conn->real_escape_string($_POST['message']);

  $conn->query("INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')");
  $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #e3f2fd; font-family: 'Segoe UI', sans-serif; }
    .contact-box {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
  <div class="contact-box">
    <h2 class="text-center mb-4">Contact Us</h2>

    <?php if (isset($success)): ?>
      <div class="alert alert-success">Message sent successfully!</div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" class="form-control" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea class="form-control" rows="5" name="message" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i> Send Message</button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
