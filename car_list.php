<?php
session_start();
include("db.php");

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$showAll = isset($_GET['show_all']);

$page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
$limit = $showAll ? 1000 : 6;
$offset = ($page - 1) * $limit;

$baseQuery = "FROM cars WHERE active = 1";
$whereClauses = [];

if (!empty($search)) {
  $safeSearch = $conn->real_escape_string($search);
  $whereClauses[] = "name LIKE '%$safeSearch%'";
}
if (!empty($type)) {
  $safeType = $conn->real_escape_string($type);
  $whereClauses[] = "car_type = '$safeType'";
}
if (!empty($whereClauses)) {
  $baseQuery .= " AND " . implode(" AND ", $whereClauses);
}

$countQuery = "SELECT COUNT(*) as total " . $baseQuery;
$totalResult = $conn->query($countQuery)->fetch_assoc();
$totalCars = $totalResult['total'];
$totalPages = ceil($totalCars / $limit);

$dataQuery = "SELECT * " . $baseQuery . " ORDER BY id DESC LIMIT $limit OFFSET $offset";
$cars = $conn->query($dataQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Car List - GoDrive</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #e3f2fd; font-family: 'Segoe UI', sans-serif; }
    .filter-box {
      background: #fff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
      background-color: #fff;
    }
    .card:hover { transform: translateY(-5px); }
    .carousel-item img {
      height: 200px;
      object-fit: cover;
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
    }
    .star { color: gold; }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-4">
  <div class="filter-box">
    <form class="row g-3" method="GET">
      <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search by car name..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="col-md-4">
        <select name="type" class="form-select">
          <option value="">All Car Types</option>
          <option value="SUV" <?= $type == 'SUV' ? 'selected' : '' ?>>SUV</option>
          <option value="Sedan" <?= $type == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
          <option value="Sport" <?= $type == 'Sport' ? 'selected' : '' ?>>Sport</option>
          <option value="Hatchback" <?= $type == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-primary"><i class="bi bi-search me-1"></i> Search</button>
      </div>
    </form>
  </div>
</div>

<div class="container mb-4">
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
    <?php if ($cars->num_rows > 0): ?>
      <?php while ($car = $cars->fetch_assoc()): ?>
        <?php
        $today = date("Y-m-d");
        $fullyBooked = false;
        $nextBookingText = '';
        $futureBookings = $conn->query("SELECT pickup_date, drop_date 
                                        FROM bookings 
                                        WHERE car_id={$car['id']} AND booking_status != 'Cancelled' AND drop_date >= '$today' 
                                        ORDER BY pickup_date ASC LIMIT 1");
        if ($futureBookings && $row = $futureBookings->fetch_assoc()) {
            $fullyBooked = true;
            $nextBookingText = date("d M Y", strtotime($row['pickup_date'])) . " to " . date("d M Y", strtotime($row['drop_date']));
        }
        ?>
        <div class="col">
          <div class="card h-100">

            <!-- 3-image Carousel -->
            <div id="carousel<?= $car['id'] ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
              <div class="carousel-inner">
                <?php foreach (['image1','image2','image3'] as $index => $img): ?>
                  <?php if(!empty($car[$img])): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                      <img src="car_uploads/<?= htmlspecialchars($car[$img]) ?>" class="d-block w-100" alt="<?= htmlspecialchars($car['name']) ?> Image <?= $index+1 ?>">
                    </div>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $car['id'] ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $car['id'] ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($car['name']) ?></h5>
              <p class="card-text mb-1">
                <span class="text-muted">Type:</span> <?= htmlspecialchars($car['car_type']) ?><br>
                <span class="text-muted">Fuel:</span> <?= htmlspecialchars($car['fuel_type']) ?> |
                <span class="text-muted">Transmission:</span> <?= htmlspecialchars($car['transmission']) ?><br>
                <span class="text-muted">Seats:</span> <?= htmlspecialchars($car['seat_count']) ?>
              </p>
              <h6 class="text-success fw-bold mb-2">₹<?= htmlspecialchars($car['price']) ?>/day</h6>
              <div class="mb-2">
                <span class="star">&#9733;&#9733;&#9733;&#9734;&#9734;</span>
                <!-- <small class="text-muted ms-1">(120 reviews)</small> -->
              </div>

              <!-- <?php if ($fullyBooked): ?>
                <span class="badge bg-danger w-100 py-2 fs-6 mb-1"><i class="bi bi-x-circle"></i> Booked</span>
                <small class="text-muted d-block text-center mb-2">Next Booking: <?= $nextBookingText ?></small>
              <?php endif; ?> -->

              <!-- View Details Button Always Visible -->
              <a href="car_details.php?car_id=<?= $car['id'] ?>" class="btn btn-sm btn-outline-primary w-100 mt-1">
                <i class="bi bi-eye me-1"></i> View Details
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">No cars found matching your criteria.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if (!$showAll && $totalPages > 1): ?>
<div class="container mb-4 text-center">
  <a href="?search=<?= urlencode($search) ?>&type=<?= urlencode($type) ?>&show_all=1" class="btn btn-outline-primary">
    <i class="bi bi-plus-circle me-1"></i> Load All Cars
  </a>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
