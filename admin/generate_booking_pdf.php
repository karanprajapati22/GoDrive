<?php
require '../vendor/autoload.php';
use Dompdf\Dompdf;

$conn = new mysqli("localhost", "root", "", "godrive",3307);

// Filter logic
$filter = $_GET['filter'] ?? '';
$where = '';

if ($filter === 'daily') {
    $subtitle = "📅 Daily Booking Report";
    $where = "WHERE DATE(created_at) = CURDATE()";
} elseif ($filter === 'weekly') {
    $subtitle = "📆 Weekly Booking Report";
    $where = "WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter === 'monthly') {
    $subtitle = "🗓️ Monthly Booking Report";
    $where = "WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
} else {
    $subtitle = "📊 All Bookings Report";
}

// Fetch booking data
$query = "SELECT b.*, u.fullname, u.license_no, c.name AS car_name 
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN cars c ON b.car_id = c.id
          $where ORDER BY b.created_at DESC";
$result = $conn->query($query);

// HTML PDF Template
$html = '
<style>
  body { font-family: sans-serif; margin:0; padding:0; }
  .header {
    text-align: center;
    margin-bottom: 15px;
  }
  .header img {
    width: 80px;
    height: auto;
    margin-bottom: 5px;
  }
  .main-title {
    font-size: 26px;
    font-weight: bold;
    color: #0b5ed7;
    margin-bottom: 5px;
  }
  .admin-title {
    font-size: 22px;
    font-weight: bold;
    color: #0d6efd;
    margin-bottom: 3px;
  }
  .title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
    margin-top: 10px;
  }
  th, td {
    border: 1px solid #888;
    padding: 6px 8px;
    text-align: center;
  }
  th {
    background-color: #0d6efd;
    color: white;
  }
  tr:nth-child(even) {
    background-color: #f2f2f2;
  }
</style>

<div class="header">
  <img src="../car_uploads/img/logo.png" alt="GoDrive Logo">
  <div class="main-title">GoDrive Report</div>
  <div class="admin-title">Admin Reports</div>
  <div class="title">GoDrive - Car Rental Service</div>
  <div>' . $subtitle . '</div>
</div>
<table>
<thead>
  <tr>
    <th>#</th>
    <th>User</th>
    <th>License</th>
    <th>Car</th>
    <th>Pickup</th>
    <th>Drop</th>
    <th>Amount</th>
    <th>Payment</th>
    <th>Status</th>
  </tr>
</thead>
<tbody>';

// Data rows
$i = 1;
while ($row = $result->fetch_assoc()) {
    $html .= "<tr>
      <td>{$i}</td>
      <td>{$row['fullname']}</td>
      <td>{$row['license_no']}</td>
      <td>{$row['car_name']}</td>
      <td>{$row['pickup_date']}</td>
      <td>{$row['drop_date']}</td>
      <td>₹{$row['total_amount']}</td>
      <td>{$row['payment_method']}</td>
      <td>{$row['booking_status']}</td>
    </tr>";
    $i++;
}

$html .= "</tbody></table>";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("GoDrive_Bookings_Report.pdf", ["Attachment" => false]);
exit;
?>
