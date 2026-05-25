<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: user_login.php");
  exit;
}

// Get car and booking data from session or POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Store booking info in session to finalize after payment
  $_SESSION['booking'] = [
    'car_id' => $_POST['car_id'],
    'pickup_date' => $_POST['pickup_date'],
    'drop_date' => $_POST['drop_date'],
    'pickup_location' => $_POST['pickup_location'],
    'destination_location' => $_POST['destination_location'],
    'address' => $_POST['address'],
    'total_amount' => $_POST['total_amount'],
    'license_image' => $_POST['license_image'],
  ];
  $amount = $_POST['total_amount'] * 100; // Razorpay accepts in paise
} else {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Razorpay Payment</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="text-center">
    <h2>Redirecting to Razorpay...</h2>
    <p>Please wait...</p>
  </div>

  <script>
    var options = {
      "key": "rzp_test_W0CW3EJKobiaS2", // ✅ Replace with your Razorpay Key ID
      "amount": "<?= $amount ?>",
      "currency": "INR",
      "name": "GoDrive",
      "description": "Car Booking Payment",
      "handler": function (response) {
        // Redirect to finalize_booking.php with success status
        window.location.href = "finalize_booking.php?status=success&payment_id=" + response.razorpay_payment_id;
      },
      "prefill": {
        "name": "<?= $_SESSION['fullname'] ?? 'Customer' ?>",
        "email": "<?= $_SESSION['email'] ?? '' ?>"
      },
      "theme": {
        "color": "#198754"
      }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
  </script>
</body>
</html>
