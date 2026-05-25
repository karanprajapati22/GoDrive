<?php
$conn = new mysqli("localhost", "root", "", "godrive",3307);

$user_id = $_GET['user_id'] ?? 0;
$response = ['html' => ''];

$stmt = $conn->prepare("SELECT u.fullname, IFNULL(w.balance, 0) as balance FROM users u LEFT JOIN wallets w ON u.id = w.user_id WHERE u.id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$txnStmt = $conn->prepare("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC");
$txnStmt->bind_param("i", $user_id);
$txnStmt->execute();
$transactions = $txnStmt->get_result();

ob_start(); ?>
<div class="card p-4 mb-4">
  <h5><?= htmlspecialchars($user['fullname']) ?></h5>
  <p><strong>Current Balance:</strong> ₹<?= number_format($user['balance'], 2) ?></p>

  <form id="wallet-form" class="row g-3">
    <input type="hidden" name="user_id" value="<?= $user_id ?>">
    <div class="col-md-3">
      <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
    </div>
    <div class="col-md-3">
      <select name="type" class="form-select" required>
        <option value="Credit">Credit</option>
        <option value="Debit">Debit</option>
      </select>
    </div>
    <div class="col-md-4">
      <input type="text" name="description" class="form-control" placeholder="Description (optional)">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Update</button>
    </div>
  </form>
</div>

<h5>📜 Transaction History</h5>
<table class="table table-bordered table-hover mt-3">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Type</th>
      <th>Amount</th>
      <th>Description</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 1; if ($transactions->num_rows > 0): while ($txn = $transactions->fetch_assoc()): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td><span class="badge <?= $txn['type'] === 'Credit' ? 'bg-success' : 'bg-danger' ?>"><?= $txn['type'] ?></span></td>
      <td>₹<?= number_format($txn['amount'], 2) ?></td>
      <td><?= htmlspecialchars($txn['description'] ?? '-') ?></td>
      <td><?= date('d M Y, h:i A', strtotime($txn['created_at'])) ?></td>
    </tr>
    <?php endwhile; else: ?>
    <tr><td colspan="5">No transactions yet.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<?php
$response['html'] = ob_get_clean();
header('Content-Type: application/json');
echo json_encode($response);
