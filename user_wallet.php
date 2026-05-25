<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['user_id'])) {
  header("Location: user_login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$wallet = $conn->query("SELECT balance FROM wallets WHERE user_id = $user_id")->fetch_assoc();
$transactions = $conn->query("SELECT * FROM wallet_transactions WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Wallet - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    .wallet-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .table td, .table th {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
  <div class="wallet-card">
    <h2 class="text-primary mb-4">💳 My Wallet</h2>

    <?php if (isset($_SESSION['wallet_msg'])): ?>
      <div class="alert alert-success"><?= $_SESSION['wallet_msg']; unset($_SESSION['wallet_msg']); ?></div>
    <?php endif; ?>

    <p><strong>Current Balance:</strong> 
      <span class="badge bg-success fs-5">₹<?= number_format($wallet['balance'] ?? 0, 2) ?></span>
    </p>

    <div class="mt-4 mb-4">
      <form id="walletForm" method="POST" action="wallet_topup.php">
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <div class="row g-2">
          <div class="col-md-3">
            <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter Amount (₹)" min="1" required>
          </div>
          <div class="col-md-3">
            <button type="button" class="btn btn-success" id="rzp-button">Add Money via Razorpay</button>
          </div>
        </div>
      </form>
    </div>

    <h4 class="mt-5 mb-3">🧾 Transaction History</h4>
    <?php if ($transactions->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>Date</th>
              <th>Type</th>
              <th>Amount</th>
              <th>Description</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $transactions->fetch_assoc()): ?>
            <tr>
              <td><?= $row['created_at'] ?></td>
              <td>
                <span class="badge <?= $row['type'] === 'Credit' ? 'bg-success' : 'bg-danger' ?>">
                  <?= $row['type'] ?>
                </span>
              </td>
              <td>₹<?= number_format($row['amount'], 2) ?></td>
              <td><?= htmlspecialchars($row['description']) ?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-warning">No transactions yet.</div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
document.getElementById('rzp-button').onclick = function(e) {
  e.preventDefault();
  let amount = document.getElementById('amount').value;
  if (!amount || amount < 1) {
    alert("Please enter a valid amount");
    return;
  }

  const options = {
    "key": "rzp_test_3OMwWuk9g2WIOa", // Replace with live key on production
    "amount": amount * 100,
    "currency": "INR",
    "name": "GoDrive Wallet",
    "description": "Add Wallet Funds",
    "handler": function (response) {
      document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
      document.getElementById('walletForm').submit();
    },
    "theme": { "color": "#198754" }
  };

  const rzp = new Razorpay(options);
  rzp.open();
};
</script>

</body>
</html>
