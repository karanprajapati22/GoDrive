<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}

$totalCars = $conn->query("SELECT COUNT(*) AS total FROM cars")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$totalBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f7fa;
    }
    .dashboard-title {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 30px;
    }
    .card-stat {
      border: none;
      border-radius: 12px;
      transition: transform 0.2s ease;
    }
    .card-stat:hover {
      transform: scale(1.02);
    }
    .card-icon {
      font-size: 40px;
      margin-bottom: 10px;
    }
    .admin-header {
      background: #343a40;
    }
    .admin-header .nav-link {
      color: #fff !important;
    }
    .admin-header .nav-link:hover {
      text-decoration: underline;
    }
    #barChart {
      max-height: 300px;
    }
  </style>
</head>
<body>

<!-- Header Navigation -->
<nav class="admin-header navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">GoDrive Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">🏠 Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_add_car.php">➕ Add Car</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_manage_cars.php">🚘 Manage Cars</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_users.php">👥 Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_manage_bookings.php">📑 View Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_messages.php">🗨️ View Message</a></li>        
        <!-- <li class="nav-item"><a class="nav-link" href="admin_wallets.php">💼 Wallet</a></li>         -->
        <li class="nav-item"><a class="nav-link" href="admin_reports.php">reports</a></li>        

      </ul>
      <span class="navbar-text text-white me-3">Welcome, <?= $_SESSION['username'] ?> (Admin)</span>
      <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
  </div>
</nav>

<!-- Dashboard Section -->
<div class="container my-5">
  <div class="dashboard-title text-center">📊 Dashboard Overview</div>

  <!-- Stat Cards -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card p-4 text-center bg-primary text-white card-stat">
        <div class="card-icon">🚗</div>
        <h5>Total Cars</h5>
        <h2><?= $totalCars ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-success text-white card-stat">
        <div class="card-icon">👤</div>
        <h5>Total Users</h5>
        <h2><?= $totalUsers ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-warning text-dark card-stat">
        <div class="card-icon">📅</div>
        <h5>Total Bookings</h5>
        <h2><?= $totalBookings ?></h2>
      </div>
    </div>
  </div>

  <!-- Bar Chart Section -->
  <div class="row">
    <div class="col-md-12">
      <div class="card p-4">
        <h5 class="mb-3">📊 Summary Chart</h5>
        <canvas id="barChart"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Chart Script -->
<script>
  const barCtx = document.getElementById('barChart').getContext('2d');
  new Chart(barCtx, {
    type: 'bar',
    data: {
      labels: ['Cars', 'Users', 'Bookings'],
      datasets: [{
        label: 'Total Count',
        data: [<?= $totalCars ?>, <?= $totalUsers ?>, <?= $totalBookings ?>],
        backgroundColor: ['#aecbfa', '#b9fbc0', '#fff3b0'], // Light Blue, Light Green, Light Yellow
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
