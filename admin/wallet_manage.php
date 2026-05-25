<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit;
}

$user_id = $_GET['user_id'] ?? null;

$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
$wallet = $conn->query("SELECT * FROM wallets WHERE user_id = $user_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Wallet Manage (Single User) - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="p-4">
  <div class="container">
    <h3>Manage Wallet for: <?= htmlspecialchars($user['fullname']) ?></h3>
    <div class="card mt-4">
      <div class="card-body">
        <h5>Current Wallet Balance: ₹<span id="wallet-balance"><?= $wallet['balance'] ?? 0 ?></span></h5>
        <div class="row mt-4">
          <div class="col-md-5">
            <input type="number" id="amount" class="form-control" placeholder="Enter amount">
          </div>
          <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-success" onclick="updateWallet('credit')">Credit</button>
            <button class="btn btn-danger" onclick="updateWallet('debit')">Debit</button>
          </div>
        </div>
        <div id="status-msg" class="mt-3"></div>
      </div>
    </div>
  </div>
  <script>
function updateWallet(type) {
  const amount = $('#amount').val();
  const description = $('#description').val();

  if (!amount || amount <= 0) {
    $('#status-msg').html('<div class="text-danger">Enter valid amount</div>');
    return;
  }

  $.post('wallet_action.php', {
    user_id: <?= $user_id ?>,
    amount: amount,
    type: type,
    description: description
  }, function (res) {
    if (res.status === 'success') {
      $('#wallet-balance').text(res.new_balance);
      $('#status-msg').html('<div class="text-success">Amount ' + (res.type === 'Credit' ? 'credited' : 'debited') + '.</div>');
    } else {
      $('#status-msg').html('<div class="text-danger">Failed to update wallet.</div>');
    }
  }, 'json');
}

</script>

</body>
</html>
