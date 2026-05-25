<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    die("Unauthorized access.");
}

$booking_id = (int)$_GET['booking_id'];
$user_id = $_SESSION['user_id'];

$query = "SELECT b.*, u.fullname, u.email, u.phone, u.license_no, u.address,
          c.name AS car_name, c.fuel_type, c.transmission, c.price
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN cars c ON b.car_id = c.id
          WHERE b.id = $booking_id AND b.user_id = $user_id AND b.booking_status = 'Accepted'";

$result = $conn->query($query);
if (!$result || $result->num_rows === 0) {
    die("Invoice not available.");
}
$data = $result->fetch_assoc();

$invoiceNo = 'INV-' . str_pad($data['id'], 6, '0', STR_PAD_LEFT);
$invoiceDate = date('d M Y', strtotime($data['created_at']));
$period = (strtotime($data['drop_date']) - strtotime($data['pickup_date'])) / 86400;
$days = max(1, intval($period));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Receipt #<?= $invoiceNo ?> | GoDrive</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(100deg, #fafeff 60%, #e9f1fd 100%);
      font-family: 'Montserrat', 'Segoe UI', Arial;
      padding: 0 0 32px 0;
    }
    .receipt-sheet {
      background: #fff;
      max-width: 750px;
      margin: 40px auto 24px;
      border-radius: 22px;
      box-shadow: 0 6px 34px 0 #42bff735;
      position: relative;
      padding: 0;
      overflow: hidden;
    }
    .receipt-header {
      background: linear-gradient(90deg, #b8e0fe 60%, #e0f3ff 100%);
      color: #222;
      padding: 45px 30px 30px 30px;
      position: relative;
      text-align: left;
      border-radius: 22px 22px 0 0;
    }
    .receipt-header .logo-img {
      width: 120px; margin-bottom: 2px;
      filter: drop-shadow(0 1px 3px #aecaea3a);
    }
    .receipt-tag {
      position: absolute;
      top: 30px; right: 36px;
      background: #fafcff;
      color: #37aac9;
      font-size: 1em;
      font-weight: 700;
      border-radius: 14px;
      box-shadow: 0 1px 9px #86d5f22c;
      padding: .14em .95em;
      letter-spacing: .02em;
      border: 1.5px solid #c0e7f7;
    }
    .invoice-details-table {
      margin-top: 28px; margin-bottom: 7px;
      width: 100%;
      font-size: 1.12em;
    }
    .receipt-main-info {
      padding: 28px 24px 0 24px;
      border-radius: 0;
      background: none;
    }
    .section-label {
      font-size: 1.05em;
      font-weight: bold;
      color: #77b3df;
      letter-spacing: .01em;
      border-left: 5px solid #7ed6fc;
      margin-bottom: 13px;
      padding-left: 11px;
      margin-top: 29px;
    }
    .info-line {
      display: flex; justify-content: space-between; gap:19px; flex-wrap:wrap;
      font-size: 1.09em;
      margin-bottom: 2px;
    }
    .info-label {
      color: #7ba4d0;
      font-weight: 600;
    }
    .highlight-card {
      background: linear-gradient(90deg, #e4f6ff 55%, #f1fbff 100%);
      border-radius: 13px; 
      box-shadow:0 1px 8px #91d9ec28;
      padding: 17px 15px 14px 15px;
      margin-bottom: 11px;
      font-size: 1.12em;
    }
    .summary-line { display:flex;justify-content:space-between; font-size:1.08em; margin-bottom:5px;}
    .total-line-big {
      font-size:1.15em;font-weight:800;
      color:#169f6e;
      border-top:1.5px dotted #c4e4fc;
      margin-top:12px;padding-top:8px;
    }
    .done-status {
      display: inline-block;
      background: #13d692;
      color: #fff;
      font-weight: 700;
      font-size: .99em;
      border-radius: 99em;
      padding: .37em 1em;
      margin-top:7px;
      letter-spacing: .03em;
      box-shadow:0 1px 5px #a2e1d626;
    }
    .footer-note {
      background: #f7fdff;
      border-radius: 0 0 22px 22px;
      text-align: center;
      font-size:1.08em;
      color: #82b1cc;
      margin-top: 23px;
      padding: 17px 10px 18px 10px;
    }
    .invoice-table td {
      padding: 5px 0;
    }
    .keyval { color: #4dbbe8; font-weight: 700; font-size: .99em; }
    .sublabel { color: #8fbac4; font-size: 0.90em; }
    .tag-detail {
      background:#ecfaff;color:#38b6cc;
      padding:.12em .88em;border-radius:99em;
      font-size:.91em;font-weight:600;
      margin-left:9px;
    }
    .print-btn {
      position:fixed;top:18px;right:22px;z-index:1000;
      border-radius: 21px; letter-spacing: .01em;
    }
    @media print {
      .print-btn { display: none;}
      body { background:#fff;}
      .receipt-sheet{ box-shadow:none;}
      .footer-note { color:#8ba2b5!important;}
    }
    @media (max-width:767px){
      .receipt-sheet { border-radius:0;margin:0 }
      .receipt-header { padding:20px 11px 14px 11px;text-align:center;}
      .receipt-tag {top:11px;right:11px;}
      .receipt-main-info {padding:10px 5px 0 5px;}
    }
  </style>
</head>
<body>

<button onclick="window.print()" class="btn btn-success print-btn shadow-lg">
  <i class="bi bi-printer-fill"></i> Print Invoice
</button>

<div class="receipt-sheet">
  <div class="receipt-header d-flex flex-wrap align-items-center justify-content-between">
    <div>
      <?php if (file_exists("assets/logo.png")): ?>
        <img src="assets/logo.png" class="logo-img mb-2" alt="GoDrive Logo"><br>
      <?php endif; ?>
      <span style="font-size:2.1em;font-weight:700;color:#5db2e6;">GoDrive</span>
      <span class="d-block" style="font-size:1.08em;opacity:.93;color:#99bfe1;">Car Rental Receipt</span>
    </div>
    <div class="text-end" style="min-width:120px;">
      <span class="receipt-tag"><i class="bi bi-receipt"></i> <?= $invoiceNo ?></span>
      <span class="sublabel mt-2 d-block">Booking #<?= $data['id'] ?></span>
      <span class="done-status"><i class="bi bi-check-circle"></i> PAID</span>
    </div>
  </div>
  <div class="receipt-main-info">

    <!-- Invoice info + Dates -->
    <div class="summary-line mb-2" style="color:#85bcd8;">
      <span><i class="bi bi-calendar-event"></i> Invoice Date: <b><?= $invoiceDate ?></b></span>
      <span><i class="bi bi-clock-history"></i> Days Hired: <b><?= $days ?></b></span>
      <span><i class="bi bi-currency-rupee"></i> <?= number_format($data['total_amount'],2) ?></span>
    </div>

    <!-- Customer Section -->
    <div class="section-label mt-2"><i class="bi bi-person-badge"></i> Customer Info</div>
    <table class="invoice-table" width="100%">
      <tr>
        <td class="info-label">Name</td>
        <td class="keyval"><?= htmlspecialchars($data['fullname']) ?></td>
        <td rowspan="5" style="vertical-align:top;" class="text-end d-none d-md-table-cell">
          <?php if ($data['license_no']): ?>
            <span class="tag-detail"><i class="bi bi-card-heading"></i> DL: <?= htmlspecialchars($data['license_no']) ?></span>
          <?php endif; ?>
        </td>
      </tr>
      <tr>
        <td class="info-label">Email</td>
        <td><?= htmlspecialchars($data['email']) ?></td>
      </tr>
      <tr>
        <td class="info-label">Phone</td>
        <td><?= htmlspecialchars($data['phone']) ?></td>
      </tr>
      <tr>
        <td colspan="2" class="info-label" style="padding-top:7px">Address</td>
      </tr>
      <tr>
        <td colspan="2"><?= htmlspecialchars($data['address']) ?></td>
      </tr>
    </table>

    <!-- Car & Booking Details -->
    <div class="section-label mt-3"><i class="bi bi-car-front"></i> Vehicle & Booking</div>
    <table class="invoice-table" width="100%">
      <tr>
        <td class="info-label">Car</td>
        <td class="keyval"><?= htmlspecialchars($data['car_name']) ?></td>
        <td><span class="tag-detail"><?= htmlspecialchars($data['fuel_type']) ?> / <?= htmlspecialchars($data['transmission']) ?></span></td>
      </tr>
      <tr>
        <td class="info-label">Pickup</td>
        <td><?= date("D, d M Y", strtotime($data['pickup_date'])) ?></td>
        <td class="info-label">Drop</td>
        <td><?= date("D, d M Y", strtotime($data['drop_date'])) ?></td>
      </tr>
      <tr>
        <td class="info-label">Payment</td>
        <td>
          <?= htmlspecialchars($data['payment_method']) ?>
        </td>
        <td class="info-label">Booking ID</td>
        <td><?= $data['id']?></td>
      </tr>
    </table>

    <!-- Fare breakdown -->
    <div class="section-label mt-3 mb-1"><i class="bi bi-cash-coin"></i> Fare & Payment Details</div>
    <div class="highlight-card mb-3">
      <div class="summary-line">
        <span>Car Rate (per day)</span>
        <span>₹<?= number_format($data['price'],2) ?></span>
      </div>
      <div class="summary-line">
        <span>Rental Days</span>
        <span><?= $days ?></span>
      </div>
      <div class="summary-line">
        <span class="fw-bold">Subtotal</span>
        <span class="fw-bold">₹<?= number_format($data['price']*$days,2) ?></span>
      </div>
      <div class="summary-line total-line-big">
        <span><i class="bi bi-wallet"></i> <b>Total Paid</b></span>
        <span>₹<?= number_format($data['total_amount'],2) ?></span>
      </div>
    </div>

    <?php if($data['license_no']): ?>
    <div style="font-size:.97em;color:#49b6cd;">
      <i class="bi bi-card-heading"></i> License Number: <strong><?= htmlspecialchars($data['license_no']) ?></strong>
    </div>
    <?php endif; ?>
  </div>
  <div class="footer-note">
    <hr class="mb-3">
    Thank you for choosing <strong style="color:#55b1db;">GoDrive</strong>!
    <div style="font-size:.95em">
      Visit: <a href="https://www.godrive.com" target="_blank" style="color:#18abc8;">www.godrive.com</a>
      | Email: <a href="mailto:support@godrive.com" style="color:#18abc8;">support@godrive.com</a>
    </div>
    <span class="d-block mt-2" style="font-size:.89em;color:#9cb8cc">
      -- This is your customer receipt.<br>
      For any queries, please quote your Booking or Invoice number.
    </span>
  </div>
</div>
</body>
</html>
