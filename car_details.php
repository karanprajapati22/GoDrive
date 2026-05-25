<?php
session_start();
include("db.php");

if (!isset($_GET['car_id']) || !is_numeric($_GET['car_id'])) {
    header("Location: index.php");
    exit;
}

$car_id = (int)$_GET['car_id'];
$query = "SELECT * FROM cars WHERE id = $car_id AND active = 1";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo "<div class='alert alert-danger'>Car not found or inactive.</div>";
    exit;
}

$car = $result->fetch_assoc();

// check booking status
$availabilityQuery = "SELECT * FROM bookings WHERE car_id = $car_id AND booking_status = 'booked'";
$availabilityResult = $conn->query($availabilityQuery);
$isBooked = $availabilityResult->num_rows > 0;


$car_type = $conn->real_escape_string($car['car_type']);
$similarQuery = "SELECT * FROM cars WHERE car_type = '$car_type' AND id != $car_id AND active = 1 ORDER BY RAND() LIMIT 3";
$similarCars = $conn->query($similarQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($car['name']) ?> - Details | GoDrive</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    background: linear-gradient(117deg, #f2f8fc 68%, #dbe8f6 100%);
    font-family: 'Montserrat', Arial, 'Segoe UI', sans-serif;
    color: #202B37;
    min-height: 100vh;
}
.details-hero-section {
    background: #fff;
    border-radius: 28px;
    box-shadow: 0 16px 48px 2px rgba(52, 97, 170, 0.09);
    padding: 38px 38px 30px;
    margin-top: 36px;
    margin-bottom: 44px;
}
@media (max-width: 991px){
    .details-hero-section {padding: 22px 13px; margin-top:22px;}
}
.carousel-inner img {
    height: 340px;
    object-fit: cover;
    border-radius: 18px;
}
@media (max-width: 991px){
    .carousel-inner img {height: 210px;}
}
.carousel-indicators [data-bs-target] {
    background-color: #3a79df;
    width: 8px; height: 8px; border-radius: 50%;
}
.details-info-box {
    background: #f8fbff;
    border-radius: 19px;
    box-shadow: 0 5px 15px rgba(50,117,210,0.06);
    padding: 36px 26px 33px;
    margin-left: 0;
    margin-top: 0;
}
@media (max-width: 991px){
    .details-info-box { padding:20px 9px;}
}
.details-info-box h2 {
    font-weight: 700;
    color: #1356ce;
    margin-bottom: .8em;
}
.details-info-box .specs {
    font-size: 1.12em;
    color: #4e6581;
    margin-bottom: 8px;
}
.price-tag {
    font-size: 1.6rem;
    font-weight: bold;
    color: #1da943;
}
.btn-book {
    font-weight: 700;
    font-size: 1.12rem;
    padding: .73em 2.9em;
    letter-spacing: .03em;
    border-radius: 66px;
}
.section-title {
    border-left: 5px solid #266df6;
    padding-left: 13px;
    margin-bottom: 27px !important;
    font-weight: 700;
    font-size: 1.35rem;
    letter-spacing: .02em;
    color: #2c4e85;
}
.similar-card {
    border: none;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 8px 28px 3px rgba(46,87,186,0.09);
    background: #fff;
    transition: transform .19s cubic-bezier(.4,2,.3,1), box-shadow .21s;
    position: relative;
}
.similar-card:hover {
    transform: translateY(-5px) scale(1.012);
    box-shadow: 0 14px 34px 0 rgba(44,68,126,.15);
}
.similar-card .card-img-top {
    height: 145px;
    object-fit: cover;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    transition: filter .16s;
}
.similar-card:hover .card-img-top {
    filter: brightness(108%);
}
.similar-badge {
    position: absolute;
    top: 14px; left: 14px;
    background: rgba(41, 98, 244,.87);
    color: #fff;
    font-size: .85em;
    padding: .21em 0.91em;
    border-radius: 77em;
    font-weight: 600;
}
.similar-card-title {
    font-weight: 600; color:#2c4e85; font-size:1.09rem;
}
.similar-card .card-footer {
    background: transparent;
    border-top: none;
}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <div class="details-hero-section" >
    <div class="row g-5 align-items-center">
      <!-- Car Images -->
      <div class="col-lg-6">
        <div id="carImagesCarousel" class="carousel slide">
          <div class="carousel-inner">
            <?php
              $images = [$car['image1'], $car['image2'], $car['image3']];
              $activeSet = false;
              foreach ($images as $img) {
                if (!empty($img)) {
                  echo '<div class="carousel-item '.(!$activeSet ? 'active' : '').'">';
                  echo '<img src="car_uploads/'.htmlspecialchars($img).'" class="d-block w-100 shadow-sm" alt="Car Image">';
                  echo '</div>';
                  $activeSet = true;
                }
              }
            ?>
          </div>
          <?php
          $imgCount = count(array_filter($images));
          if($imgCount > 1): ?>
          <button class="carousel-control-prev" type="button" data-bs-target="#carImagesCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carImagesCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
          <div class="carousel-indicators mt-2">
            <?php for($i=0,$j=0;$i<3;$i++) {
                if (!empty($images[$i])) {
                  echo '<button type="button" data-bs-target="#carImagesCarousel" data-bs-slide-to="'.$j.'" '.($j==0?'class="active"':'').'></button>';
                  $j++;
                }
            } ?>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Car Details -->
      <div class="col-lg-6">
        <div class="details-info-box">
          <h2>
            <?= htmlspecialchars($car['name']) ?>
            <?php if ($isBooked): ?>
              <span class="badge bg-danger ms-2">Not Available</span>
            <?php else: ?>
              <span class="badge bg-success ms-2">Available</span>
            <?php endif; ?>
          </h2>
          <div class="specs mb-1"><i class="bi bi-truck-front me-1"></i> Type: <span class="fw-semibold"><?= htmlspecialchars($car['car_type']) ?></span></div>
          <div class="specs mb-1"><i class="bi bi-fuel-pump me-1"></i> Fuel: <span><?= htmlspecialchars($car['fuel_type']) ?></span></div>
          <div class="specs mb-1"><i class="bi bi-gear-wide-connected me-1"></i> Transmission: <span><?= htmlspecialchars($car['transmission']) ?></span></div>
          <div class="specs mb-1"><i class="bi bi-people me-1"></i> Seats: <span><?= htmlspecialchars($car['seat_count']) ?></span></div>
          <div class="mb-3 mt-3 price-tag">₹<?= number_format($car['price']) ?> <span class="fs-6 fw-normal text-secondary">/ day</span></div>
          
          <?php if (!$isBooked): ?>
            <?php if (isset($_SESSION['user_id'])): ?>
              <a href="book_car.php?car_id=<?= $car['id']; ?>" class="btn btn-success btn-book px-5 shadow-sm"><i class="bi bi-calendar-check me-2"></i>Book Now</a>
            <?php else: ?>
              <a href="user_login.php" class="btn btn-outline-primary btn-book px-5 shadow-sm">Login to Book</a>
            <?php endif; ?>
          <?php else: ?>
            <button class="btn btn-secondary btn-book px-5 shadow-sm" disabled><i class="bi bi-x-circle me-2"></i>Not Available</button>
          <?php endif; ?>

          <div class="mt-4">
            <!-- <span class="text-muted small">ID: <?= htmlspecialchars($car['id']) ?></span> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Similar Cars Section -->
<div class="container mb-5">
  <div class="section-title">Similar Cars</div>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
    <?php if ($similarCars->num_rows > 0): ?>
      <?php while ($sim = $similarCars->fetch_assoc()): 
        $starCount = rand(4,5);
        $reviewCount = rand(20,150);
        ?>
        <div class="col">
          <div class="card similar-card h-100 shadow-sm">
            <span class="similar-badge"><?= htmlspecialchars($sim['car_type']) ?></span>
            <a href="car_details.php?car_id=<?= $sim['id']; ?>">
              <img src="car_uploads/<?= htmlspecialchars($sim['image1']) ?>" class="card-img-top" alt="<?= htmlspecialchars($sim['name']); ?>">
            </a>
            <div class="card-body pb-2 pt-3">
              <div class="similar-card-title mb-2"><?= htmlspecialchars($sim['name']) ?></div>
              <div class="mb-1 text-muted small"><i class="bi bi-fuel-pump me-1"></i><?= htmlspecialchars($sim['fuel_type']); ?> | <i class="bi bi-people me-1"></i><?= htmlspecialchars($sim['seat_count']); ?> Seats</div>
              <div class="mb-1 fw-bold price-tag fs-6">₹<?= number_format($sim['price']) ?> <span class="text-secondary fw-normal">/ day</span></div>
              <div class="mb-2 small text-warning" style="letter-spacing:1px">
                <?php for($i=1;$i<=5;$i++) echo $i<=$starCount?'&#9733;':'&#9734;'; ?>
                <span class="text-muted ms-1">(<?= $reviewCount ?>)</span>
              </div>
            </div>
            <div class="card-footer p-2 d-grid">
              <a href="car_details.php?car_id=<?= $sim['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">See Details <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-info text-center">No similar cars found.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
