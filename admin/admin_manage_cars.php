<?php
session_start();
include("../db.php");

// Redirect if not admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}

$msg = "";

// Delete car
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM cars WHERE id = $id");
    $msg = "Car deleted successfully.";
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $car = $conn->query("SELECT active FROM cars WHERE id = $id")->fetch_assoc();
    if ($car) {
        $status = $car['active'] ? 0 : 1;
        $conn->query("UPDATE cars SET active = $status WHERE id = $id");
        $msg = "Car status updated.";
    }
}

// Update car
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fuel = $_POST['fuel_type'];
    $trans = $_POST['transmission'];
    $seat = $_POST['seat_count'];
    $type = $_POST['car_type'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE cars SET name=?, fuel_type=?, transmission=?, seat_count=?, car_type=?, price=? WHERE id=?");
    $stmt->bind_param("sssisii", $name, $fuel, $trans, $seat, $type, $price, $id);
    $stmt->execute();
    $msg = "Car updated successfully.";
}

// Fetch cars with optional search
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM cars WHERE name LIKE '%$search%' ORDER BY id DESC";
$cars = $conn->query($query);

// Edit form fetch
$editCar = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editCar = $conn->query("SELECT * FROM cars WHERE id = $id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Cars - GoDrive Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img { width: 70px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 5px; }
    .form-select, .form-control { font-size: 14px; }
  </style>
</head>
<body class="bg-light">
<?php
include("admin_header.php");
?>
<div class="container mt-4">
  <h2>🚗 Manage Cars</h2>
  <form class="row mb-3" method="GET">
    <div class="col-md-4">
      <input type="text" name="search" class="form-control" placeholder="Search car..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary">Search</button>
    </div>
  </form>

  <?php if ($msg): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <?php if ($editCar): ?>
    <div class="card p-3 mb-4">
      <h5>Edit Car: <?= htmlspecialchars($editCar['name']) ?></h5>
      <form method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?= $editCar['id'] ?>">
        <div class="col-md-6">
          <label>Car Name</label>
          <input type="text" name="name" class="form-control" value="<?= $editCar['name'] ?>" required>
        </div>
        <div class="col-md-6">
          <label>Fuel Type</label>
          <select name="fuel_type" class="form-select">
            <?php foreach (["Petrol", "Diesel", "CNG", "EV"] as $opt): ?>
              <option <?= $editCar['fuel_type'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label>Transmission</label>
          <select name="transmission" class="form-select">
            <option <?= $editCar['transmission'] == "Manual" ? 'selected' : '' ?>>Manual</option>
            <option <?= $editCar['transmission'] == "Auto" ? 'selected' : '' ?>>Auto</option>
          </select>
        </div>
        <div class="col-md-6">
          <label>Seat Count</label>
          <select name="seat_count" class="form-select">
            <?php foreach ([4, 5, 7] as $opt): ?>
              <option value="<?= $opt ?>" <?= $editCar['seat_count'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label>Car Type</label>
          <select name="car_type" class="form-select">
            <?php foreach (["SUV", "Sedan", "Sport", "Hatchback"] as $opt): ?>
              <option <?= $editCar['car_type'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label>Price (₹/day)</label>
          <input type="number" name="price" class="form-control" value="<?= $editCar['price'] ?>" required>
        </div>
        <div class="col-12">
          <button type="submit" name="update" class="btn btn-primary">Update</button>
          <a href="admin_manage_cars.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Images</th>
          <th>Fuel</th>
          <th>Transmission</th>
          <th>Seats</th>
          <th>Type</th>
          <th>Price</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($car = $cars->fetch_assoc()): ?>
        <tr>
          <td><?= $car['id'] ?></td>
          <td><?= htmlspecialchars($car['name']) ?></td>
          <td>
            <?php if (!empty($car['image1'])) echo "<img src='../car_uploads/{$car['image1']}'>"; ?>
            <?php if (!empty($car['image2'])) echo "<img src='../car_uploads/{$car['image2']}'>"; ?>
            <?php if (!empty($car['image3'])) echo "<img src='../car_uploads/{$car['image3']}'>"; ?>
          </td>
          <td><?= $car['fuel_type'] ?></td>
          <td><?= $car['transmission'] ?></td>
          <td><?= $car['seat_count'] ?></td>
          <td><?= $car['car_type'] ?></td>
          <td>₹<?= $car['price'] ?>/day</td>
          <td>
            <?php
              $isActive = isset($car['active']) && $car['active'] == 1;
              $btnClass = $isActive ? 'btn-success' : 'btn-warning';
              $btnText = $isActive ? 'Active' : 'Deactive';
            ?>
            <a href="?toggle=<?= $car['id'] ?>" class="btn btn-sm <?= $btnClass ?>"><?= $btnText ?></a>
          </td>
          <td>
            <a href="?edit=<?= $car['id'] ?>" class="btn btn-sm btn-info">Edit</a>
            <a href="?delete=<?= $car['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this car?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
