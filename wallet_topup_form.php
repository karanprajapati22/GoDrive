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
  <title>Add Wallet Balance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
  <h2 class="mb-4">💰 Add Money to Wallet</h2>
  <div class="card p-4 shadow">
    <label class="form-label">Enter Amount (₹)</label>
    <input type="number" id="amount" class="form-control" placeholder="e.g., 200" min="10" required>
    <button class="btn btn-success mt-3" onclick="startRazorpay()">Proceed to Pay</button>
  </div>
</div>

<!-- Hidden form to submit after Razorpay success -->
<form id="topupForm" action="wallet_topup_success.php" method="POST" style="display:none;">
  <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
  <input type="hidden" name="amount" id="amount_input">
</form>

<script>
function startRazorpay() {
  const amount = parseInt(document.getElementById("amount").value);
  if (!amount || amount < 10) {
    alert("Please enter a valid amount (minimum ₹10)");
    return;
  }

  const options = {
    key: "rzp_test_3OMwWuk9g2WIOa", // Replace with your Razorpay key
    amount: amount * 100,
    currency: "INR",
    name: "GoDrive Wallet",
    description: "Wallet Top-Up",
    handler: function (response) {
      document.getElementById("razorpay_payment_id").value = response.razorpay_payment_id;
      document.getElementById("amount_input").value = amount;
      document.getElementById("topupForm").submit();
    },
    theme: { color: "#198754" }
  };

  const rzp = new Razorpay(options);
  rzp.open();
}
</script>

</body>
</html>
