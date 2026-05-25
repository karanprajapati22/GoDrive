<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: user_login.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Profile - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container mt-5">
  <h2>👤 Manage Profile</h2>
  <p>This page will allow users to update their name, email, password, etc.</p>
  <!-- Add your form fields here -->
</div>

</body>
</html>
