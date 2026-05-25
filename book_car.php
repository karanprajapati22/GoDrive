<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

require 'send_invoice_email.php';

$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;

// Fetch car
$stmtCar = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmtCar->bind_param("i", $car_id);
$stmtCar->execute();
$carResult = $stmtCar->get_result();
$car = $carResult->fetch_assoc();

if (!$car) {
    die("Invalid car selected.");
}

// Get logged-in user details safely
$user_id = $_SESSION['user_id'];
$userResult = $conn->query("SELECT fullname, email FROM users WHERE id = $user_id");

if ($userResult && $userResult->num_rows > 0) {
    $user = $userResult->fetch_assoc();
    $sessionFullname = $user['fullname'];
} else {
    session_destroy();
    header("Location: user_login.php");
    exit;
}

// Fetch already booked dates and hours for this car
$bookedDates = [];
$bookedHours = [];
$res = $conn->query("SELECT pickup_date, drop_date FROM bookings WHERE car_id=$car_id AND booking_status != 'Cancelled'");
while ($row = $res->fetch_assoc()) {
    $start = strtotime($row['pickup_date']);
    $end = strtotime($row['drop_date']);
    
    $current = $start;
    while ($current <= $end) {
        $date = date("Y-m-d", $current);
        $hour = date("H", $current);
        
        if (!isset($bookedHours[$date])) {
            $bookedHours[$date] = [];
        }
        $bookedHours[$date][] = intval($hour);
        
        if (count($bookedHours[$date]) >= 24) {
            $bookedDates[] = $date;
        }
        $current += 3600;
    }
}
$bookedDatesJson = json_encode($bookedDates);
$bookedHoursJson = json_encode($bookedHours);

// Handle booking submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname'] ?? $sessionFullname);
    $pickup_date = $_POST['pickup_date'];
    $pickup_time = $_POST['pickup_time'];
    $drop_date = $_POST['drop_date'];
    $drop_time = $_POST['drop_time'];
    $pickup = $pickup_date . ' ' . $pickup_time;
    $drop = $drop_date . ' ' . $drop_time;
    $pickup_location = $_POST['pickup_location'];
    $destination_location = $_POST['destination_location'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'] ?? 'Cash';
    $transaction_id = $_POST['razorpay_payment_id'] ?? '';

    // Check overlapping bookings
    $check = $conn->prepare("SELECT COUNT(*) as cnt FROM bookings WHERE car_id=? AND booking_status != 'Cancelled' AND NOT (drop_date < ? OR pickup_date > ?)");
    $check->bind_param("iss", $car_id, $pickup, $drop);
    $check->execute();
    $cnt = $check->get_result()->fetch_assoc()['cnt'];

    if ($cnt > 0) {
        $msg = "❌ Car is already booked for selected dates.";
    } else {
        $hours = (strtotime($drop) - strtotime($pickup)) / 3600;
        $hours = $hours > 0 ? $hours : 1;
        $hourly_rate = $car['price'] / 24;
        $total = $hours * $hourly_rate;

        $license_image = "";
        if (isset($_FILES['license_image']) && $_FILES['license_image']['error'] == 0) {
            $uploadDir = "uploads/licenses/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $license_image = time() . '_' . basename($_FILES["license_image"]["name"]);
            move_uploaded_file($_FILES["license_image"]["tmp_name"], $uploadDir . $license_image);
        }

        if ($payment_method === 'Wallet') {
            $wallet = $conn->query("SELECT balance FROM wallets WHERE user_id = $user_id")->fetch_assoc();
            if (!$wallet || $wallet['balance'] < $total) {
                $msg = "❌ Insufficient wallet balance.";
            } else {
                $conn->query("UPDATE wallets SET balance = balance - $total WHERE user_id = $user_id");
                $conn->query("INSERT INTO wallet_transactions (user_id, type, amount) VALUES ($user_id, 'Debit', $total)");
            }
        }

        if (!isset($msg)) {
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, car_id, pickup_date, drop_date, pickup_location, destination_location, address, payment_method, transaction_id, total_amount, license_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssssssss", $user_id, $car_id, $pickup, $drop, $pickup_location, $destination_location, $address, $payment_method, $transaction_id, $total, $license_image);

            if ($stmt->execute()) {
                $booking_id = $stmt->insert_id;
                $stmtPay = $conn->prepare("INSERT INTO payments (booking_id, user_id, amount, payment_method, transaction_id) VALUES (?, ?, ?, ?, ?)");
                $stmtPay->bind_param("iisss", $booking_id, $user_id, $total, $payment_method, $transaction_id);
                $stmtPay->execute();

                $invoice = "
                    <h2 style='color:#198754;'>GoDrive Invoice</h2>
                    <p>Hi <b>{$fullname}</b>,</p>
                    <p>Thank you for booking <strong>{$car['name']}</strong>.</p>
                    <p><b>Booking ID:</b> #{$booking_id}</p>
                    <p><b>Pickup:</b> $pickup<br><b>Drop:</b> $drop</p>
                    <p><b>Total:</b> ₹$total via $payment_method</p>
                    <hr><small>GoDrive Rentals | www.godrive.com</small>
                ";

                sendInvoiceEmail($user['email'], $fullname, $invoice);
                header("Location: my_bookings.php?booking_id=$booking_id");
                exit;
            } else {
                $msg = "Booking failed: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Car - GoDrive</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover {
    background-color: #ffcccc !important;
    text-decoration: line-through !important;
    color: #999 !important;
}
.car-img { height:240px; object-fit:cover; }
.duration-box {
    background: linear-gradient(135deg,#d1e7dd,#a7d7c7);
    border:2px solid #198754;
    border-radius:12px;
    padding:20px;
    text-align:center;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
    margin-bottom:20px;
}
.duration-box span { font-weight:500; color:#0f5132; }
.duration-box h5 { font-size:1.2rem; color:#0f5132; margin-bottom:10px; }
.duration-box i { margin-right:5px; animation: bounce 1.2s infinite; }
@keyframes bounce {
    0%,100%{ transform: translateY(0);}
    50% { transform: translateY(-5px);}
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
  <div class="booking-card mt-5 p-4 bg-white rounded shadow-sm">
    <h2 class="mb-4">Book This Car</h2>
    <div class="row g-4">
      <div class="col-md-5">
        <img src="car_uploads/<?= htmlspecialchars($car['image1']) ?>" class="d-block w-100 car-img" alt="<?= htmlspecialchars($car['name']) ?>">
        <div class="summary-price mt-3">
          <span><i class="bi bi-car-front"></i> <b><?=htmlspecialchars($car['name'])?></b></span><br>
          <span class="badge bg-primary-subtle text-primary fw-normal mt-2"><?=htmlspecialchars($car['car_type'])?></span><br>
          Rate: ₹<?=number_format($car['price'])?>/day (₹<?=number_format($car['price']/24,2)?>/hour)
        </div>
      </div>
      <div class="col-md-7">
        <form method="POST" enctype="multipart/form-data" id="bookingForm" autocomplete="off">
          <input type="hidden" name="payment_method" id="payment_method" value="Cash">
          <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="">

          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($sessionFullname) ?>" placeholder="Enter your name" required>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label>Pickup Date</label>
              <input type="text" id="pickup_date" name="pickup_date" class="form-control" required placeholder="Select pickup date">
            </div>
            <div class="col-sm-6">
              <label>Pickup Time</label>
              <input type="text" id="pickup_time" name="pickup_time" class="form-control" required placeholder="Select pickup time">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label>Drop Date</label>
              <input type="text" id="drop_date" name="drop_date" class="form-control" required placeholder="Select drop date">
            </div>
            <div class="col-sm-6">
              <label>Drop Time</label>
              <input type="text" id="drop_time" name="drop_time" class="form-control" required placeholder="Select drop time">
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 mb-3">
              <label class="form-label">Pickup Location</label>
              <input type="text" name="pickup_location" class="form-control" required placeholder="Enter pickup location">
            </div>
            <div class="col-sm-6 mb-3">
              <label class="form-label">Destination Location</label>
              <input type="text" name="destination_location" class="form-control" required placeholder="Enter destination location">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required placeholder="Enter your address"></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label">Upload Driving License</label>
            <input type="file" name="license_image" class="form-control" accept="image/*" required>
          </div>

          <!-- Attractive Timer Box -->
          <div class="duration-box">
            <h5><i class="bi bi-clock-history"></i> Rental Summary</h5>
            <div id="rentalTimer">⏱ Select Pickup & Drop</div>
            <div class="d-flex justify-content-between mt-2">
              <span>Total Hours:</span>
              <span id="total_hours">0</span>
            </div>
            <div class="d-flex justify-content-between">
              <span>Total Amount:</span>
              <span id="total_amount">₹0.00</span>
            </div>
          </div>

          <?php if(isset($msg)): ?>
            <div class="alert alert-danger"><?= $msg ?></div>
          <?php endif; ?>

          <div class="mb-3">
            <button type="submit" class="btn btn-outline-primary me-2"><i class="bi bi-cash-coin"></i> Book with Cash</button>
            <button type="button" class="btn btn-success me-2" id="rzp-button"><i class="bi bi-credit-card-2-front"></i> Pay with Razorpay</button>
            <button type="submit" onclick="document.getElementById('payment_method').value='Wallet';" class="btn btn-warning"><i class="bi bi-wallet2"></i> Pay with Wallet</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
const bookedDates = <?= $bookedDatesJson ?>;
const bookedHours = <?= $bookedHoursJson ?>;

// Initialize datepickers
const pickupDatePicker = flatpickr("#pickup_date", {
  dateFormat: "Y-m-d",
  minDate: "today",
  disable: bookedDates,
  onChange: function(selectedDates, dateStr) { dropDatePicker.set('minDate', dateStr); calculateTotal(); }
});
const dropDatePicker = flatpickr("#drop_date", {
  dateFormat: "Y-m-d",
  minDate: "today",
  disable: bookedDates,
  onChange: calculateTotal
});

// Time pickers
const pickupTimePicker = flatpickr("#pickup_time", {
  enableTime: true,
  noCalendar: true,
  dateFormat: "H:i",
  time_24hr: true,
  minuteIncrement: 60,
  onChange: calculateTotal
});
const dropTimePicker = flatpickr("#drop_time", {
  enableTime: true,
  noCalendar: true,
  dateFormat: "H:i",
  time_24hr: true,
  minuteIncrement: 60,
  onChange: calculateTotal
});

// Calculate duration and amount
function calculateTotal() {
    const pickupDate = document.getElementById('pickup_date').value;
    const pickupTime = document.getElementById('pickup_time').value;
    const dropDate = document.getElementById('drop_date').value;
    const dropTime = document.getElementById('drop_time').value;
    const timerElem = document.getElementById('rentalTimer');

    if(pickupDate && pickupTime && dropDate && dropTime) {
        const start = new Date(`${pickupDate}T${pickupTime}`);
        const end = new Date(`${dropDate}T${dropTime}`);
        let diffMs = end-start;

        if(diffMs<=0){
            timerElem.innerHTML = '❌ Invalid selection';
            document.getElementById('total_hours').textContent = 0;
            document.getElementById('total_amount').textContent = '₹0.00';
            return {hours:0,total:0};
        }

        const days = Math.floor(diffMs / (1000*60*60*24));
        diffMs -= days*1000*60*60*24;
        const hours = Math.floor(diffMs / (1000*60*60));
        diffMs -= hours*1000*60*60;
        const minutes = Math.floor(diffMs / (1000*60));

        timerElem.innerHTML = `<i class="bi bi-stopwatch"></i> ${days} <span>days</span>, ${hours} <span>hrs</span>, ${minutes} <span>mins</span>`;

        const totalHours = Math.ceil((end-start)/(1000*60*60));
        const hourlyRate = <?= $car['price'] ?>/24;
        const total = totalHours*hourlyRate;

        document.getElementById('total_hours').textContent = totalHours;
        document.getElementById('total_amount').textContent = '₹'+total.toFixed(2);
        return {hours:totalHours,total:total};
    } else {
        timerElem.innerHTML='⏱ Select Pickup & Drop';
        document.getElementById('total_hours').textContent=0;
        document.getElementById('total_amount').textContent='₹0.00';
        return {hours:0,total:0};
    }
}

// Razorpay
document.getElementById('rzp-button').addEventListener('click',function(e){
    e.preventDefault();
    const form = document.getElementById('bookingForm');
    if(!form.checkValidity()){ form.reportValidity(); return; }
    const calculation = calculateTotal();
    if(calculation.total<=0){ alert("Invalid booking duration"); return; }
    const options = {
        key:"rzp_test_3OMwWuk9g2WIOa",
        amount:Math.round(calculation.total*100),
        currency:"INR",
        name:"GoDrive Rentals",
        description:"Car Booking Payment",
        handler:function(response){
            if(response.razorpay_payment_id){
                document.getElementById('razorpay_payment_id').value=response.razorpay_payment_id;
                document.getElementById('payment_method').value="Razorpay";
                form.submit();
            } else { alert("Payment failed."); }
        },
        theme:{color:"#198754"}
    };
    const rzp=new Razorpay(options);
    rzp.open();
});
</script>

</body>
</html>
