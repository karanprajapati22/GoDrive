<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['user_id'])) {
  header("Location: user_login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$amount = intval($_POST['amount'] ?? 0);

if ($razorpay_payment_id && $amount > 0) {

  // 🔁 Check if wallet exists
  $wallet_check = $conn->query("SELECT * FROM wallets WHERE user_id = $user_id");

  if ($wallet_check->num_rows === 0) {
    // 🚀 Create wallet if not exists
    $conn->query("INSERT INTO wallets (user_id, balance) VALUES ($user_id, 0)");
  }

  // 💰 Update wallet balance
  $conn->query("UPDATE wallets SET balance = balance + $amount WHERE user_id = $user_id");

  // 🧾 Log the transaction
  $desc = "Wallet top-up via Razorpay. Txn ID: $razorpay_payment_id";
  $stmt = $conn->prepare("INSERT INTO wallet_transactions (user_id, type, amount, description) VALUES (?, 'Credit', ?, ?)");
  $stmt->bind_param("iis", $user_id, $amount, $desc);
  $stmt->execute();

  // ✅ Redirect to home with success flag
  header("Location: home.php?wallet_success=1");
  exit;

} else {
  echo "<script>alert('Payment failed or invalid amount.'); window.location='wallet_topup_form.php';</script>";
}
?>
