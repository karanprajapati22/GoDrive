<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Add cancellation_reason column to bookings table if it doesn't exist
$checkColumn = $conn->query("SHOW COLUMNS FROM bookings LIKE 'cancellation_reason'");
if ($checkColumn->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN cancellation_reason TEXT DEFAULT NULL");
}

// Cancel booking if requested
if (isset($_POST['cancel_id'])) {
    require_once 'includes/send_mail.php';
    
    $cancel_id = intval($_POST['cancel_id']);
    $reason = $conn->real_escape_string($_POST['cancellation_reason']);
    
    // Get booking details to check 24-hour restriction
    $bookingQuery = $conn->query("SELECT b.*, c.name AS car_name, u.email, u.fullname 
                                 FROM bookings b 
                                 JOIN cars c ON b.car_id = c.id 
                                 JOIN users u ON b.user_id = u.id 
                                 WHERE b.id = $cancel_id AND b.user_id = $user_id");
    
    if ($bookingQuery->num_rows > 0) {
        $booking = $bookingQuery->fetch_assoc();
        $bookingTime = strtotime($booking['created_at']);
        $currentTime = time();
        $hoursDiff = ($currentTime - $bookingTime) / 3600;
        
        if ($hoursDiff <= 24) {
            // Update booking status and save reason
            $conn->query("UPDATE bookings SET booking_status = 'Cancelled', cancellation_reason = '$reason' WHERE id = $cancel_id AND user_id = $user_id");
            
            // Auto-accept any pending bookings that were made with payment
            if ($conn->affected_rows > 0) {
                $conn->query("UPDATE bookings SET booking_status = 'Accepted' WHERE payment_method != 'Cash' AND booking_status = 'Pending'");
                
                // Send cancellation email
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'foodbites2024@gmail.com';
                    $mail->Password = 'xtcx nlba dvet twto';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                    
                    $mail->setFrom('foodbites2024@gmail.com', 'GoDrive');
                    $mail->addAddress($booking['email']);
                    
                    $mail->isHTML(true);
                    $mail->Subject = 'GoDrive - Booking Cancellation Confirmation';
                    
                    $pickupDate = date("d M Y", strtotime($booking['pickup_date']));
                    $dropDate = date("d M Y", strtotime($booking['drop_date']));
                    
                    $mail->Body = "
                        <h2>Booking Cancellation Confirmation</h2>
                        <p>Dear {$booking['fullname']},</p>
                        <p>Your booking has been successfully cancelled.</p>
                        <p><strong>Booking Details:</strong></p>
                        <ul>
                            <li>Booking ID: #{$booking['id']}</li>
                            <li>Car: {$booking['car_name']}</li>
                            <li>Pickup Date: {$pickupDate}</li>
                            <li>Drop Date: {$dropDate}</li>
                            <li>Amount: ₹{$booking['total_amount']}</li>
                        </ul>
                        <p><strong>Cancellation Reason:</strong> {$reason}</p>
                        <p>If you have any questions, please contact our support team.</p>
                        <p>Thank you for using GoDrive!</p>
                    ";
                    
                    $mail->send();
                } catch (Exception $e) {
                    // Email failed but booking was still cancelled
                }
            }
            
            $_SESSION['message'] = "Booking cancelled successfully.";
        } else {
            $_SESSION['error'] = "Cancellation failed. You can only cancel bookings within 24 hours of making them.";
        }
    }
    
    header("Location: my_bookings.php");
    exit;
}

$bookings = $conn->query("
    SELECT b.*, c.name AS car_name, c.fuel_type, c.transmission, c.image1, c.car_type 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.id 
    WHERE b.user_id = $user_id 
    ORDER BY b.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Bookings - GoDrive</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <style>
    /* === STYLES SAME AS YOUR CURRENT CODE === */
    body {background: linear-gradient(106deg, #f3faff 65%, #e2eefd 100%); font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; min-height: 100vh; letter-spacing:0.01em;}
    .booking-section-title {font-weight: 700; color: #246cc7; border-left: 5px solid #2684ef; font-size: 2rem; background: #e6f0fb; border-radius: 0 14px 14px 0; margin: 46px 0 32px 0; padding: 0.6em 1.1em; box-shadow: 0 7px 20px #3086d611; display: inline-flex; align-items:center; gap:12px;}
    .booking-cards {display: flex; flex-wrap: wrap; gap: 2rem; justify-content: flex-start;}
    .booking-card {background: #fff; border-radius: 19px; box-shadow: 0 8px 36px 4px #2555c91a; padding: 0; flex: 1 1 340px; max-width: 380px; display: flex; flex-direction: column; margin-bottom: 16px; transition:transform .15s,box-shadow 0.2s; position: relative; overflow: hidden; min-width:260px;}
    .booking-card:hover {transform: translateY(-6px) scale(1.0205); box-shadow: 0 19px 48px 0 #1a63c62c;}
    .car-hero-img {width: 100%; max-width:100vw; height: 168px; object-fit: cover; border-radius: 19px 19px 0 0; position:relative; z-index:1; transition:filter 0.15s,transform 0.23s cubic-bezier(.31,1.3,.7,1.02);}
    .booking-card:hover .car-hero-img { filter:brightness(106%) grayscale(0.06); transform:scale(1.021);}
    .card-type-badge {position: absolute; top: 18px; left: 18px; background: #2684ef; color: #fff; font-size:.91em; font-weight:600; padding: .14em .84em; border-radius: 99em; box-shadow: 0 1px 10px #3085d672; z-index:3; letter-spacing:.03em;}
    .card-status {position: absolute; top:14px; right:14px; padding:.4em .95em; border-radius:99em; font-size:.98em; font-weight:700; color:#fff; box-shadow:0 1.5px 10px #1d3a4b1a; text-shadow:0 1px 4px #4a6686cc; letter-spacing:.01em; border: none; animation: statuspop .7s cubic-bezier(.34,2,.44,.93);}
    .Pending{background: linear-gradient(90deg,#ffd75d,#ffe796); color:#836800;}
    .Accepted{background: linear-gradient(90deg,#38b9ff 62%,#92e4ff 100%);}
    .Rejected{background: linear-gradient(95deg,#fd7373,#ffbaba);}
    .Completed{background:linear-gradient(92deg,#1cbc7f 80%,#bff5d2 100%);}
    .Cancelled{background:linear-gradient(85deg,#bcc3cf 80%, #f4f9fa);}
    @keyframes statuspop {0%{transform:scale(0.5) translateY(-27px);} 100%{transform:scale(1) translateY(0);}}
    .booking-details {padding: 1.1em 1.2em 0.45em 1.2em; flex: 1; display:flex; flex-direction:column;}
    .car-title {font-size: 1.19rem; font-weight: 700; color: #2675c6; margin-bottom: 2px;}
    .car-id {font-size:.97em; color:#a7b5ce;margin-bottom:8px;}
    .timeline-dates {display:flex; align-items:center; gap:11px; font-size:1em; margin-bottom: 8px;font-weight:500;}
    .timeline-dot {border-radius:99em;width:12px;height:12px;background:#2686e9;display:inline-block;}
    .timeline-bar {flex:1;height:3px;background:linear-gradient(90deg,#2686e9,#49b3e0 90%);border-radius:2px;}
    .pickup-drop-label {font-size: .99em; font-weight:600; color:#236fd2;}
    .pickup-drop-date, .route-location {font-size: .98em; color:#4375b1;}
    .route-arrow { color:#278ec8;font-size:1.35em;}
    .booking-amount-row, .booking-payment-row {font-size: 1.01em; display:flex; align-items:center; gap:8px; margin-bottom: 6px;}
    .amnt-label {color: #73a328;}
    .amount-value { font-weight: bold; color:#18a96e; font-size:1.11em;}
    .payment-badge { border-radius:99em; font-size: .97em; font-weight:600; padding: .30em 1em; }
    .payment-cash    { background:#faf5cc;color:#927510;border:1px solid #ece289;}
    .payment-wallet  { background:#e0fad5; color:#246e3b;border:1px solid #baf0a7;}
    .payment-razorpay{ background:#e9eeff; color:#196eca; border:1px solid #b5d8ff;}
    .action-box {display: flex; align-items:end; gap:12px;padding-bottom:1em;margin-top:6px;}
    .btn-action, .btn-receipt {font-size: .98em; border-radius: 21px !important; font-weight: 600; padding: .27em 1.4em; outline:none; box-shadow:none; border:none; outline:none; transition: all .16s; margin-bottom: 3px;}
    .btn-receipt   { background: #27c370; color: #fff; }
    .btn-receipt:hover { background: #21a85e; }
    .btn-action    { background:#fff0ea; color:#d46d65; border:1px solid #ffc4b0;}
    .btn-action:hover { background: #fff8f4; color: #d45340;}
    .flag-license { font-weight:600;}
    .flag-license.yes { color:#199b40;}
    .flag-license.no  { color:#e1313a;}
    .empty-bookings-block {padding: 66px 0 33px 0; text-align: center; color: #888; font-size: 1.24em; font-weight: 600; letter-spacing: .01em;}
    .empty-bookings-block .btn {margin-top: 21px; font-size: 1.1em; border-radius: 55px; font-weight: 700; letter-spacing: .01em;}
    @media (max-width: 991px) {.booking-cards{ gap:1.2rem;} .booking-card{min-width:75vw;} .car-hero-img{height:125px;}}
    @media (max-width: 576px) {.booking-section-title{ font-size:1.1rem; padding:6px 1.1em; } .booking-card{ min-width:96vw;} .car-hero-img{height:90px;} .booking-details{padding:.9em .8em 0.1em .8em;} .action-box{flex-direction:column;}}
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <div class="booking-section-title mt-2 mb-2">
    <i class="bi bi-calendar2-range"></i> My Bookings
  </div>

  <?php if ($bookings->num_rows > 0): ?>
    <div class="booking-cards">
      <?php while ($row = $bookings->fetch_assoc()): ?>
        <?php $bookingTime = strtotime($row['created_at']); $currentTime = time(); $hoursDiff = ($currentTime - $bookingTime)/3600; ?>
        <div class="booking-card">
          <?php if ($row['image1']): ?>
            <img src="car_uploads/<?= htmlspecialchars($row['image1']) ?>" class="car-hero-img" alt="Car Image">
          <?php else: ?>
            <div style="background:#e3e8ef;height:138px;" class="w-100"></div>
          <?php endif; ?>
          <span class="card-type-badge"><?= htmlspecialchars($row['car_type']); ?></span>
          <span class="card-status <?= $row['booking_status'] ?>"><?= $row['booking_status'] ?></span>
          <div class="booking-details">
            <div class="car-title"><?= htmlspecialchars($row['car_name']); ?></div>
            <div class="car-id">Booking #<?= $row['id'] ?></div>

            <div class="timeline-dates mb-1">
              <span class="pickup-drop-label">Pickup</span>
              <span class="timeline-dot"></span>
              <span class="pickup-drop-date"><?= date("d M Y", strtotime($row['pickup_date'])) ?></span>
              <span class="timeline-bar"></span>
              <span class="pickup-drop-label">Drop</span>
              <span class="timeline-dot"></span>
              <span class="pickup-drop-date"><?= date("d M Y", strtotime($row['drop_date'])) ?></span>
            </div>

            <div class="booking-amount-row mt-2">
              <span class="amnt-label"><i class="bi bi-currency-rupee"></i> Total</span>
              <span class="amount-value">₹<?= number_format($row['total_amount'], 2) ?></span>
            </div>

            <div class="booking-payment-row">
              <span class="amnt-label"><i class="bi bi-receipt"></i> Payment:</span>
              <span class="payment-badge payment-<?= strtolower($row['payment_method']) ?>">
                <?= htmlspecialchars($row['payment_method']); ?>
              </span>
            </div>

            <div class="booking-payment-row">
              <span><i class="bi bi-fuel-pump"></i> <?= $row['fuel_type']; ?> | <i class="bi bi-gear"></i> <?= $row['transmission']; ?></span>
            </div>

            <div class="booking-payment-row">
              <i class="bi bi-geo-alt-fill text-danger"></i>
              <span class="route-location"><?= htmlspecialchars($row['pickup_location']) ?></span>
              <span class="route-arrow"><i class="bi bi-arrow-right-short"></i></span>
              <span class="route-location"><?= htmlspecialchars($row['destination_location']) ?></span>
            </div>

            <div class="mt-1 booking-payment-row">
              <span class="flag-license <?= empty($row['license_image']) ? 'no' : 'yes' ?>">
                  <i class="bi bi-file-earmark"></i>
                  <?= empty($row['license_image']) ? 'No license uploaded' : 'License uploaded' ?>
              </span>
            </div>

            <!-- Action Box -->
            <div class="action-box mt-auto">
              <?php
                $canCancel = ($hoursDiff <= 24 && in_array($row['booking_status'], ['Pending', 'Accepted']));
                $showReceipt = in_array($row['payment_method'], ['Wallet', 'Razorpay']) && in_array($row['booking_status'], ['Accepted', 'Completed']);
              ?>

              <?php if ($showReceipt): ?>
                <a href="invoice.php?booking_id=<?= $row['id'] ?>" class="btn btn-receipt btn-sm" target="_blank"><i class="bi bi-receipt me-1"></i>Receipt</a>
              <?php endif; ?>

              <?php if ($canCancel): ?>
                <button type="button" class="btn btn-action btn-sm cancelBtn" 
                        data-id="<?= $row['id'] ?>">
                  <i class="bi bi-x-octagon"></i> Cancel
                </button>
              <?php endif; ?>

              <?php if (!$canCancel && !$showReceipt): ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-bookings-block">
      <img src="https://cdn-icons-png.flaticon.com/512/6648/6648666.png" width="95" class="mb-2" style="opacity:0.67;"><br>
      No car bookings yet.<br>
      <a href="index.php" class="btn btn-lg btn-primary shadow mt-3">
        <i class="bi bi-plus-circle"></i> Start Your First Booking
      </a>
    </div>
  <?php endif; ?>
</div>

<!-- Reusable Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true" style="z-index: 1060 !important;">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 500px; margin: 1.75rem auto;">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title">Cancel Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="my_bookings.php">
        <div class="modal-body">
          <div class="mb-3">
            <label for="cancellation_reason" class="form-label">Reason for Cancellation</label>
            <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" required></textarea>
          </div>
          <input type="hidden" name="cancel_id" id="cancel_id" value="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger">Cancel Booking</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Pass booking ID to modal
  document.querySelectorAll('.cancelBtn').forEach(btn => {
    btn.addEventListener('click', function(){
      document.getElementById('cancel_id').value = this.dataset.id;
      var modal = new bootstrap.Modal(document.getElementById('cancelModal'));
      modal.show();
    });
  });
</script>
</body>
</html>
