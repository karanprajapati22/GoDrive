<?php
session_start();
include("../db.php");

// Redirect if not admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}

// Handle booking status update
if (isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $_POST['status'];

    if (in_array($new_status, ['Accepted', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $booking_id);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Booking #$booking_id has been $new_status.";
        } else {
            $_SESSION['error'] = "Failed to update booking status.";
        }
        $stmt->close();
    }

    // Keep filter if applied
    $statusFilterRedirect = $_GET['status'] ?? '';
    header("Location: admin_manage_bookings.php" . ($statusFilterRedirect ? "?status=" . urlencode($statusFilterRedirect) : ""));
    exit;
}

// Fetch bookings
$statusFilter = $_GET['status'] ?? '';
$where = "";
if ($statusFilter && in_array($statusFilter, ['Pending', 'Accepted', 'Rejected', 'Cancelled'])) {
    $where = "WHERE b.booking_status = '$statusFilter'";
}

$sql = "SELECT b.*, u.fullname, u.license_no, c.name AS car_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN cars c ON b.car_id = c.id 
        $where
        ORDER BY b.created_at DESC";
$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img.license-img {
      max-width: 100px;
      height: auto;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="container mt-4">
  <h2 class="mb-4">📑 Manage Bookings</h2>

  <!-- Show Success/Error Alerts -->
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php elseif (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Filter and Export -->
  <form class="row mb-3" method="GET">
    <div class="col-md-4">
      <select name="status" class="form-select">
        <option value="">-- Filter by Status --</option>
        <option value="Pending" <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Accepted" <?= $statusFilter === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
        <option value="Rejected" <?= $statusFilter === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
        <option value="Cancelled" <?= $statusFilter === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-primary">Apply Filter</button>
    </div>
    <?php if ($statusFilter): ?>
    <div class="col-md-3 d-grid">
      <a href="generate_booking_pdf.php?status=<?= $statusFilter ?>" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf"></i> Export to PDF
      </a>
    </div>
    <?php endif; ?>
  </form>

  <!-- Booking Table -->
  <div class="table-responsive">
    <table class="table table-bordered bg-white table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>License No.</th>
          <th>Car</th>
          <th>Pickup</th>
          <th>Drop</th>
          <th>Address</th>
          <th>Payment</th>
          <th>Amount</th>
          <th>License Image</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($bookings->num_rows > 0): ?>
          <?php while ($b = $bookings->fetch_assoc()): ?>
            <tr>
              <td><?= $b['id'] ?></td>
              <td><?= htmlspecialchars($b['fullname']) ?></td>
              <td><?= htmlspecialchars($b['license_no']) ?></td>
              <td><?= htmlspecialchars($b['car_name']) ?></td>
              <td><?= htmlspecialchars($b['pickup_date']) ?></td>
              <td><?= htmlspecialchars($b['drop_date']) ?></td>
              <td><?= htmlspecialchars($b['address']) ?></td>
              <td><?= htmlspecialchars($b['payment_method']) ?></td>
              <td>₹<?= number_format($b['total_amount'], 2) ?></td>
              <td>
                <?php if (!empty($b['license_image'])): ?>
                  <img src="../uploads/licenses/<?= htmlspecialchars($b['license_image']) ?>" class="license-img">
                <?php else: ?>
                  <span class="text-muted">Not uploaded</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                  $badge = 'secondary';
                  if ($b['booking_status'] === 'Accepted') $badge = 'success';
                  elseif ($b['booking_status'] === 'Rejected') $badge = 'danger';
                  elseif ($b['booking_status'] === 'Pending') $badge = 'warning';
                  elseif ($b['booking_status'] === 'Cancelled') $badge = 'dark';
                ?>
                <span class="badge bg-<?= $badge ?>"><?= $b['booking_status'] ?></span>
                <?php if (!empty($b['cancellation_reason'])): ?>
                  <button type="button" class="btn btn-sm btn-outline-secondary ms-1" 
                          data-bs-toggle="tooltip" title="<?= htmlspecialchars($b['cancellation_reason']) ?>">
                    <i class="bi bi-info-circle"></i>
                  </button>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($b['booking_status'] === 'Pending'): ?>
                  <form method="POST" class="d-flex gap-1">
                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                    <button type="submit" name="update_status" value="1" 
                            class="btn btn-success btn-sm"
                            onclick="return confirmAction(this.form, 'Accepted')">Accept</button>
                    <button type="submit" name="update_status" value="1" 
                            class="btn btn-danger btn-sm"
                            onclick="return confirmAction(this.form, 'Rejected')">Reject</button>
                    <input type="hidden" name="status" value="">
                  </form>
                <?php else: ?>
                  <span class="text-muted">No action</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="12" class="text-center text-muted">No bookings found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Enable tooltips
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })

  // Confirmation popup before Accept/Reject
  function confirmAction(form, status) {
    if (confirm("Are you sure you want to " + status + " this booking?")) {
      form.status.value = status;
      return true;
    }
    return false;
  }
</script>
<?php include 'admin_footer.php'; ?>
</body>
</html>
