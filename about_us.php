<?php
session_start();
include("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #e3f2fd; font-family: 'Segoe UI', sans-serif; }
    .about-box {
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
  <div class="about-box text-center">
    <h2 class="mb-3">About GoDrive</h2>
    <p class="lead">GoDrive is your trusted car rental partner for hassle-free, affordable, and comfortable travel.</p>
    <p>
      We offer a wide range of cars including SUVs, Sedans, Hatchbacks, and Sport vehicles to suit your needs.
      Whether it's a short weekend trip or a long vacation, GoDrive makes your journey smooth with easy online booking, secure payments, and real-time support.
    </p>
    <p>
      Our mission is to provide reliable vehicles and excellent service across cities with a focus on customer satisfaction.
    </p>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
