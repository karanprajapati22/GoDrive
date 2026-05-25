<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit;
}

$user_id = $_GET['user_id'] ?? null;
$users = $conn->query("SELECT id, fullname FROM users ORDER BY fullname");
$selectedUser = null;

if ($user_id) {
  $stmt = $conn->prepare("SELECT fullname FROM users WHERE id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $selectedUser = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Wallet Manage (Single User) - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include 'admin_header.php'; ?>

<div class="container my-5">
  <h3 class="mb-4">💼 Wallet Manage (Single User)</h3>

  <form method="GET" class="mb-4">
    <div class="input-group">
      <select name="user_id" class="form-select" onchange="this.form.submit()" required>
        <option value="">-- Select User --</option>
        <?php while ($user = $users->fetch_assoc()): ?>
          <option value="<?= $user['id'] ?>" <?= ($user['id'] == $user_id) ? 'selected' : '' ?>>
            <?= htmlspecialchars($user['fullname']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>

  <?php if ($selectedUser): ?>
    <div id="wallet-section"></div>
  <?php endif; ?>
</div>

<script>
function fetchWalletSection() {
  $.get("wallet_data_ajax.php", { user_id: <?= $user_id ?> }, function(res) {
    $("#wallet-section").html(res.html);
  }, "json");
}

$(document).on("submit", "#wallet-form", function(e) {
  e.preventDefault();
  let formData = $(this).serialize();

  $.post("wallet_action.php", formData, function(response) {
    if (response.success) {
      fetchWalletSection();
    }
  }, "json");
});

<?php if ($selectedUser): ?>
$(document).ready(fetchWalletSection);
<?php endif; ?>
</script>
</body>
</html>
