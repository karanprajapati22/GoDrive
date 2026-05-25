<?php
session_start();
include("../db.php");

// Redirect if not admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}

$msg = "";

// Delete user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id");
    $msg = "User deleted successfully.";
}

// Search filter
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM users WHERE 1=1";
if (!empty($search)) {
    $safeSearch = $conn->real_escape_string($search);
    $query .= " AND (fullname LIKE '%$safeSearch%' OR email LIKE '%$safeSearch%' OR license_no LIKE '%$safeSearch%')";
}
$query .= " ORDER BY id DESC";
$users = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Users - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .table th, .table td { vertical-align: middle; }
  </style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="container mt-4">
  <h2>👥 Manage Users</h2>

  <!-- Search Bar -->
  <form class="row g-3 mb-3" method="GET">
    <div class="col-md-6">
      <input type="text" name="search" class="form-control" placeholder="Search by name, email or license..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <!-- Success Message -->
  <?php if ($msg): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>

  <!-- User Table -->
  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>License No.</th>
          <th>Address</th>
          <th>Registered On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($users->num_rows > 0): ?>
          <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
              <td><?= $user['id'] ?></td>
              <td><?= htmlspecialchars($user['fullname']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td><?= htmlspecialchars($user['phone']) ?></td>
              <td><?= htmlspecialchars($user['license_no']) ?></td>
              <td><?= htmlspecialchars($user['address']) ?></td>
              <td><?= date("d M Y", strtotime($user['created_at'])) ?></td>
              <td>
                <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center text-muted">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'admin_footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
