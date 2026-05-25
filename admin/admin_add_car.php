<?php include("../db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST"):
  $name = $_POST['name'];
  $fuel_type = $_POST['fuel_type'];
  $transmission = $_POST['transmission'];
  $seat_count = $_POST['seat_count'];
  $car_type = $_POST['car_type'];
  $price = $_POST['price'];

  $img1 = $_FILES['image1']['name'];
  $img2 = $_FILES['image2']['name'];
  $img3 = $_FILES['image3']['name'];

  move_uploaded_file($_FILES['image1']['tmp_name'], "../car_uploads/$img1");
  move_uploaded_file($_FILES['image2']['tmp_name'], "../car_uploads/$img2");
  move_uploaded_file($_FILES['image3']['tmp_name'], "../car_uploads/$img3");

  $stmt = $conn->prepare("INSERT INTO cars (name, image1, image2, image3, fuel_type, transmission, seat_count, car_type, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssssisi", $name, $img1, $img2, $img3, $fuel_type, $transmission, $seat_count, $car_type, $price);
  $stmt->execute();
  $msg = "Car added successfully!";
endif;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Car - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php
include("admin_header.php");
?>
<div class="container mt-4">
  <h2>Add Car</h2>
  <?php if (isset($msg)): ?>
    <div class="alert alert-success"><?= $msg ?></div>
  <?php endif; ?>
  <form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6"><label>Car Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="col-md-6"><label>Fuel Type</label>
      <select name="fuel_type" class="form-select">
        <option>Petrol</option><option>Diesel</option><option>CNG</option><option>EV</option>
      </select>
    </div>
    <div class="col-md-6"><label>Transmission</label>
      <select name="transmission" class="form-select">
        <option>Manual</option><option>Auto</option>
      </select>
    </div>
    <div class="col-md-6"><label>Seats</label>
      <select name="seat_count" class="form-select">
        <option>4</option><option>5</option><option>7</option>
      </select>
    </div>
    <div class="col-md-6"><label>Car Type</label>
      <select name="car_type" class="form-select">
        <option>SUV</option><option>Sedan</option><option>Sport</option><option>Hatchback</option>
      </select>
    </div>
    <div class="col-md-6"><label>Price (₹/day)</label><input type="number" name="price" class="form-control" required></div>
    <div class="col-md-4"><label>Image 1</label><input type="file" name="image1" class="form-control" required></div>
    <div class="col-md-4"><label>Image 2</label><input type="file" name="image2" class="form-control" required></div>
    <div class="col-md-4"><label>Image 3</label><input type="file" name="image3" class="form-control" required></div>
    <div class="col-12"><button class="btn btn-primary">Add Car</button></div>
  </form>
</div>

</body>

</html>
