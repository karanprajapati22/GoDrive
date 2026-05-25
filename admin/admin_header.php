<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoDrive Admin Panel</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
    .admin-header {
      background: #343a40;
      padding: 15px;
      color: white;
    }
    .admin-header a {
      color: white;
      text-decoration: none;
      margin-right: 15px;
    }
    .admin-header a:hover {
      text-decoration: underline;
    }
    .nav-link.active {
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- ✅ Admin Navbar -->
<div class="admin-header">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <div>
      <a href="admin_dashboard.php"><i class="bi bi-house-fill me-1"></i>Dashboard</a>
      <a href="admin_add_car.php"><i class="bi bi-plus-circle me-1"></i>Add Car</a>
      <a href="admin_manage_cars.php"><i class="bi bi-car-front-fill me-1"></i>Manage Cars</a>
      <a href="admin_users.php"><i class="bi bi-people-fill me-1"></i>Users</a>
      <a href="admin_manage_bookings.php"><i class="bi bi-journal-check me-1"></i>Bookings</a>
      <a href="admin_messages.php"><i class="bi bi-envelope-fill me-1"></i>Messages</a>
      <a href="admin_wallets.php"><i class=""></i>💼Wallet</a>
      <a href="admin_reports.php"><i class=""></i>Reports</a>

    </div>
    <div>
      <span>Hello, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
      <a href="logout.php" class="btn btn-sm btn-danger ms-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</div>

<!-- ✅ Page Content -->
<div class="container mt-4">
