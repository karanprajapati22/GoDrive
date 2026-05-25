<?php
session_start();
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "godrive",3307);

$response = ['success' => false];

if (!isset($_SESSION['admin_logged_in'])) {
  echo json_encode($response);
  exit;
}

$user_id = (int)$_POST['user_id'];
$amount = (float)$_POST['amount'];
$type = $_POST['type'];
$description = $_POST['description'] ?? '';

if ($user_id <= 0 || $amount <= 0 || !in_array($type, ['Credit', 'Debit'])) {
  echo json_encode($response);
  exit;
}

$conn->begin_transaction();

try {
  $conn->query("INSERT IGNORE INTO wallets (user_id, balance) VALUES ($user_id, 0)");

  $wallet = $conn->query("SELECT balance FROM wallets WHERE user_id = $user_id")->fetch_assoc();
  $current_balance = $wallet['balance'] ?? 0;

  if ($type === 'Debit') {
    if ($current_balance < $amount) throw new Exception("Insufficient balance");
    $conn->query("UPDATE wallets SET balance = balance - $amount WHERE user_id = $user_id");
  } else {
    $conn->query("UPDATE wallets SET balance = balance + $amount WHERE user_id = $user_id");
  }

  $stmt = $conn->prepare("INSERT INTO wallet_transactions (user_id, amount, type, description) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("idss", $user_id, $amount, $type, $description);
  $stmt->execute();

  $conn->commit();
  $response['success'] = true;
} catch (Exception $e) {
  $conn->rollback();
}

echo json_encode($response);
