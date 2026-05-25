<?php
session_start();
include("db.php");

$search = $_GET['search'] ?? '';
$type   = $_GET['type'] ?? '';
$sort   = $_GET['sort'] ?? '';

$query = "SELECT * FROM cars WHERE active = 1";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $query .= " AND name LIKE '%$search%'";
}

if (!empty($type)) {
    $type = $conn->real_escape_string($type);
    $query .= " AND car_type = '$type'";
}

if (!empty($sort)) {
    if ($sort == 'price_low') $query .= " ORDER BY price ASC";
    elseif ($sort == 'price_high') $query .= " ORDER BY price DESC";
    elseif ($sort == 'seats') $query .= " ORDER BY seat_count DESC";
} else {
    $query .= " ORDER BY RAND()";
}

$cars = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GoDrive - Your Premium Car Rental</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Sweetalert2 for alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #f9fcff 60%, #d8ebf8 100%);
            font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif;
            color: #202B37;
            min-height: 100vh;
        }
        .hero-section {
            position: relative;
            background: url('car_uploads/img/banner.jpg') no-repeat center center/cover;
            min-height: 62vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-mask {
            position: absolute; 
            top:0;left:0;right:0;bottom:0;
            background: rgba(44,78,129,0.59);
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            color: #fff;
            text-align: center;
            max-width: 670px;
            margin: 0 auto;
        }
        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .hero-content p {
            font-size: 1.23rem;
            margin-top: 1rem;
            letter-spacing: .02rem;
        }
        .hero-content .btn {
            margin-top: 2rem;
            font-size: 1.18rem;
            padding: .7em 2.6em;
        }
        /* Filters */
        .filter-box {
            background: #fff;
            padding: 22px 30px;
            border-radius: 18px;
            margin-top: -50px;
            box-shadow: 0 4px 24px 2px rgba(52, 78, 132,.09);
            position: relative;
            z-index: 10;
            overflow: visible;
        }
        .filter-icon {
            color: #4e97e3;
            font-size: 1.13rem;
        }
        /* Card Effects */
        .card-custom {
            border: none;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 8px 38px 3px rgba(46,87,186,0.08);
            background: #fff;
            transition: transform .18s cubic-bezier(.4,2,.3,1), box-shadow .21s;
            position: relative;
        }
        .card-custom:hover {
            transform: translateY(-8px) scale(1.022);
            box-shadow: 0 19px 45px 0 rgba(44,68,126,.16);
        }
        .card-img-top {
            height: 240px;
            object-fit: cover;
            border-bottom: 1.5px solid #dce3ea;
        }
        .card-badge {
            position: absolute;
            top: 13px; left: 13px;
            background: rgba(44,126,237,0.73);
            color: #fff;
            font-size: .93em;
            padding: .21em .87em;
            border-radius: 99em;
            font-weight: 600;
            letter-spacing: .03em;
        }
        .card-body h5 {
            font-weight: 700;
            color: #2c4e85;
            font-size: 1.27rem;
        }
        .card-body .specs {
            font-size: .98em;
            color: #6c757d;
            margin-bottom: .3em;
        }
        .card-body .price {
            font-size: 1.16rem;
            font-weight: 700;
            color: #198754;
        }
        .stars {
            font-size: 1.1em; color: #FFD600; letter-spacing: 1px;
        }
        .card-footer {
            background: transparent; 
            border-top: none;
        }
        /* Promotional/feature section */
        .promo-section {
            text-align: center;
            margin: 50px 0 24px;
        }
        .promo-section h2 {
            font-weight: 700;
            color: #2c4e85;
            margin-bottom: 6px;
        }
        .promo-section p {
            color: #666d8d;
            margin-bottom: 0;
            font-size: 1.13rem;
        }
        /* Testimonials */
        .testimonials-section {
            background: #f1f7fe;
            padding: 45px 0;
        }
        .testimonial {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 24px 1px rgba(52,97,187,0.08);
            padding: 30px 28px;
            font-style: italic;
        }
        /* Responsive */
        @media (max-width: 992px) {
            .hero-content h1 { font-size: 2.2rem;}
            .card-img-top {height: 170px;}
        }
        @media (max-width: 576px) {
            .hero-section {min-height: 41vh;}
            .filter-box { margin-top: -25px; padding: 18px 7px;}
            .card-img-top {height: 130px;}
            .card-body h5 { font-size: 0.97rem;}
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<?php if(isset($_GET['wallet_success']) && $_GET['wallet_success']==1): ?>
<script>
    Swal.fire({icon: 'success',title:'Wallet Top-up Successful!',confirmButtonColor:'#3085d6'});
</script>
<?php endif; ?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center">
    <div class="hero-mask"></div>
    <div class="hero-content">
        <h1>Find the Perfect Ride for Your Next Adventure</h1>
        <p>Rent top-rated cars from trusted partners.<br> Flexible, affordable and easy – discover your dream drive now.</p>
        <a href="#car-grid" class="btn btn-primary btn-lg shadow-lg"><i class="bi bi-search me-2"></i>Browse Cars</a>
    </div>
</section>

<!-- Filter Form -->
<div class="container">
    <div class="filter-box shadow border-0 mb-4">
        <form class="row g-2 align-items-center" method="get" autocomplete="off">
            <div class="col-md-4 mb-2 mb-md-0">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search filter-icon"></i></span>
                    <input type="text" class="form-control border-start-0" name="search" placeholder="Search car…" value="<?=htmlspecialchars($search)?>">
                </div>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="type" class="form-select" aria-label="Car type">
                    <option value="">All Types</option>
                    <option value="SUV" <?=$type==='SUV'?'selected':''?>>SUV</option>
                    <option value="Sedan" <?=$type==='Sedan'?'selected':''?>>Sedan</option>
                    <option value="Sport" <?=$type==='Sport'?'selected':''?>>Sport</option>
                    <option value="Hatchback" <?=$type==='Hatchback'?'selected':''?>>Hatchback</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="sort" class="form-select" aria-label="Sorting">
                    <option value="">Sort By</option>
                    <option value="price_low" <?=$sort==='price_low'?'selected':''?>>Price: Low to High</option>
                    <option value="price_high" <?=$sort==='price_high'?'selected':''?>>Price: High to Low</option>
                    <option value="seats" <?=$sort==='seats'?'selected':''?>>Seat Count</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Apply</button>
            </div>
        </form>
    </div>
</div>

<!-- Promo Section -->
<section class="promo-section">
    <h2>Why Choose <span style="color: #3085D6;">GoDrive?</span></h2>
    <p>Best-in-class fleet, transparent pricing, quick processing, and round-the-clock support.<br>
    Trusted by 25,000+ happy customers!</p>
</section>

<!-- Car Grid -->
<div id="car-grid" class="container mb-5">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php if($cars && $cars->num_rows>0): ?>
            <?php while($car=$cars->fetch_assoc()): 
                // Fake star rating for demo (in prod, you'll want to fetch average rating & review count from db)
                $starCount = rand(4,5);
                $reviewCount = rand(35,378);
            ?>
            <div class="col">
                <div class="card card-custom h-100 shadow-sm">
                    <span class="card-badge"><?=htmlspecialchars($car['car_type']);?></span>
                    <a href="car_details.php?car_id=<?=$car['id']?>">
                        <img src="car_uploads/<?=htmlspecialchars($car['image1'])?>" class="card-img-top" alt="<?=htmlspecialchars($car['name'])?>">
                    </a>
                    <div class="card-body px-3 pb-1 pt-3">   
                        <h5 class="card-title mb-2"><?=htmlspecialchars($car['name'])?></h5>
                        <p class="specs mb-1"><i class="bi bi-people me-1"></i> Seats: <?=htmlspecialchars($car['seat_count'])?> &nbsp; <i class="bi bi-fuel-pump-diesel me-1"></i> <?=htmlspecialchars($car['fuel_type'])?> &nbsp; <i class="bi bi-gear-fill me-1"></i> <?=htmlspecialchars($car['transmission'])?></p>
                        <div class="price mb-2">
                            ₹<?=number_format($car['price'])?> <span class="fs-6 fw-normal text-secondary">/ day</span>
                        </div>
                        <div class="mb-2 stars">
                            <?php
                            for($i=1;$i<=5;$i++) 
                                echo $i<=$starCount ? '&#9733;' : '&#9734;';
                            ?>
                            <span class="text-muted small ms-1">(<?=$reviewCount?> reviews)</span>
                        </div>
                    </div>
                    <div class="card-footer border-0 bg-white d-flex justify-content-between align-items-center">
                        <a href="car_details.php?car_id=<?=$car['id']?>" class="btn btn-outline-primary btn-sm rounded-pill">View Details <i class="bi bi-chevron-right"></i></a>
                        <span class="badge bg-success-subtle text-success rounded-pill fw-normal">
                            <?=ucfirst($car['car_type'])?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center shadow-sm py-3">No cars found matching your criteria.</div>
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Testimonials Section (Optional: You can load dynamically from database) -->
<!-- <section class="testimonials-section">
    <div class="container">
        <h3 class="text-center mb-4">What Our Customers Say</h3>
        <div class="row justify-content-center g-3">
            <div class="col-md-4">
                <div class="testimonial">
                    "Booking was smooth, the car was clean and pickup super easy! GoDrive is now my go-to rental."
                    <br><span class="fw-semibold mt-2 d-block">— Ritu Mahajan, Mumbai</span>
                </div>
            </div>
            <div class="col-md-4 d-none d-md-block">
                <div class="testimonial">
                    "Loved the flexibility and the affordable rates. Their support team is really helpful!"
                    <br><span class="fw-semibold mt-2 d-block">— Rajesh Kumar, Bengaluru</span>
                </div>
            </div>
            <div class="col-md-4 d-none d-lg-block">
                <div class="testimonial">
                    "Excellent car, spotless inside, and booking was transparent. Highly recommended platform."
                    <br><span class="fw-semibold mt-2 d-block">— Priya Desai, Pune</span>
                </div>
            </div>
        </div>
    </div>
</section> -->

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
