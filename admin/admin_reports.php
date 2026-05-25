<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "godrive", 3307);
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// Filters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$user_filter = $_GET['user_filter'] ?? '';
$car_filter = $_GET['car_filter'] ?? '';
$search = $_GET['search'] ?? '';

// Dropdown data
$users_result = $conn->query("SELECT id, fullname FROM users ORDER BY fullname");
$cars_result = $conn->query("SELECT id, name, car_type FROM cars ORDER BY name");

// Build query
$query = "SELECT b.id, b.pickup_date, b.drop_date, b.total_amount, b.payment_method, 
                 b.booking_status, u.fullname as user_name, u.email as user_email, 
                 c.name AS car_name, c.car_type
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN cars c ON b.car_id = c.id
          WHERE 1=1";

$params = []; $types = "";
if($start_date) { $query .= " AND b.pickup_date >= ?"; $params[]=$start_date; $types.="s"; }
if($end_date) { $query .= " AND b.drop_date <= ?"; $params[]=$end_date; $types.="s"; }
if($user_filter) { $query .= " AND b.user_id = ?"; $params[]=$user_filter; $types.="i"; }
if($car_filter) { $query .= " AND b.car_id = ?"; $params[]=$car_filter; $types.="i"; }
if($search) {
    $query .= " AND (u.fullname LIKE ? OR u.email LIKE ? OR c.name LIKE ? OR c.car_type LIKE ?)";
    $search_term="%$search%";
    $params=array_merge($params,[$search_term,$search_term,$search_term,$search_term]);
    $types.="ssss";
}

$query.=" ORDER BY b.pickup_date DESC";
$stmt=$conn->prepare($query);
if(!empty($params)) $stmt->bind_param($types,...$params);
$stmt->execute(); $result=$stmt->get_result();

// Stats
$total_bookings=$result->num_rows;
$total_revenue=0;
$bookings_by_month=[]; $revenue_by_month=[]; $status_counts=[];
$bookings=[];
while($row=$result->fetch_assoc()){
    $bookings[]=$row;
    $total_revenue+=$row['total_amount'];
    $month=date('M Y',strtotime($row['pickup_date']));
    $bookings_by_month[$month]=($bookings_by_month[$month]??0)+1;
    $revenue_by_month[$month]=($revenue_by_month[$month]??0)+$row['total_amount'];
    $status=ucfirst($row['booking_status']);
    $status_counts[$status]=($status_counts[$status]??0)+1;
}
ksort($bookings_by_month); ksort($revenue_by_month);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Reports - GoDrive</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<style>
body { background-color:#f0f2f5; font-family:'Segoe UI',sans-serif; }
.card { border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:20px; }
.card h5 { font-weight:600; color:#555; }
.table-hover tbody tr:hover { background-color:#f1f7ff; }
.chart-card { display: flex; flex-direction: column; justify-content: space-between; }
#barChart { height: 400px; }  /* Bar chart height */
#pieChart { height: 400px !important; max-width: 100%; }  /* Pie chart fixed height */
.status-box { display:inline-block; width:120px; text-align:center; margin-right:15px; padding:10px; border-radius:8px; color:#fff; font-weight:600; }
.status-confirmed { background-color:#1cc88a; }
.status-cancelled { background-color:#e74a3b; }
.status-pending { background-color:#f6c23e; }
/* Professional button sizing */
.filter-btn, .pdf-btn { height:42px; font-size:14px; font-weight:500; }
</style>
</head>
<body>
<?php include("admin_header.php"); ?>

<div class="container py-4">
<h2 class="mb-4">Admin Reports</h2>

<!-- Filter Form + PDF Button -->
<form class="row g-3 mb-4" method="get">
  <div class="col-md-2">
      <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
  </div>
  <div class="col-md-2">
      <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
  </div>
  <div class="col-md-2">
      <select name="user_filter" class="form-select">
          <option value="">All Users</option>
          <?php while($u=$users_result->fetch_assoc()): ?>
          <option value="<?= $u['id'] ?>" <?= $user_filter==$u['id']?'selected':'' ?>><?= htmlspecialchars($u['fullname']) ?></option>
          <?php endwhile; ?>
      </select>
  </div>
  <div class="col-md-2">
      <select name="car_filter" class="form-select">
          <option value="">All Cars</option>
          <?php while($c=$cars_result->fetch_assoc()): ?>
          <option value="<?= $c['id'] ?>" <?= $car_filter==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name'].' ('.$c['car_type'].')') ?></option>
          <?php endwhile; ?>
      </select>
  </div>
  <div class="col-md-2">
      <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Search...">
  </div>
  <div class="col-md-2 d-flex">
      <button type="submit" class="btn btn-primary filter-btn me-2 w-50">Filter</button>
      <button type="button" id="generatePDF" class="btn btn-success pdf-btn w-50">Report</button>
  </div>
</form>

<div id="reportSection">
<!-- Summary -->
<div class="row mb-4">
  <div class="col-md-3"><div class="card text-center p-3"><h5>Total Bookings</h5><h3><?= $total_bookings ?></h3></div></div>
  <div class="col-md-3"><div class="card text-center p-3"><h5>Total Revenue</h5><h3>₹<?= number_format($total_revenue,2) ?></h3></div></div>
</div>

<!-- Charts -->
<div class="row mb-4">
  <div class="col-md-6">
    <div class="card chart-card p-3">
      <h5>Monthly Bookings & Revenue</h5>
      <canvas id="barChart"></canvas>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card chart-card p-3">
      <h5>Booking Status</h5>
      <canvas id="pieChart"></canvas>
    </div>
  </div>
</div>

<!-- Table -->
<div class="card">
<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-light">
<tr><th>ID</th><th>User</th><th>Car</th><th>Pickup</th><th>Drop</th><th>Amount</th><th>Payment</th><th>Status</th></tr>
</thead>
<tbody>
<?php if(empty($bookings)): ?>
<tr><td colspan="8" class="text-center">No bookings found.</td></tr>
<?php else: foreach($bookings as $b): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= htmlspecialchars($b['user_name'].' ('.$b['user_email'].')') ?></td>
<td><?= htmlspecialchars($b['car_name'].' ('.$b['car_type'].')') ?></td>
<td><?= date('d M Y',strtotime($b['pickup_date'])) ?></td>
<td><?= date('d M Y',strtotime($b['drop_date'])) ?></td>
<td>₹<?= number_format($b['total_amount'],2) ?></td>
<td><?= htmlspecialchars($b['payment_method']) ?></td>
<td><?= htmlspecialchars(ucfirst($b['booking_status'])) ?></td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

<?php include("admin_footer.php"); ?>

<script>
// Charts
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_keys($bookings_by_month)) ?>,
        datasets:[
            { label:'Bookings', data: <?= json_encode(array_values($bookings_by_month)) ?>, backgroundColor:'rgba(54,162,235,0.7)', yAxisID:'yBookings' },
            { label:'Revenue (₹)', data: <?= json_encode(array_values($revenue_by_month)) ?>, type:'bar', borderColor:'rgba(75,192,192,1)', backgroundColor:'rgba(75,192,192,0.2)', fill:true, tension:0.3, yAxisID:'yRevenue' }
        ]
    },
    options:{
        responsive:true, interaction:{mode:'index',intersect:false}, stacked:false,
        plugins:{legend:{position:'bottom'}},
        scales:{
            yBookings:{ type:'linear', position:'left', beginAtZero:true, title:{display:true,text:'Bookings'} },
            yRevenue:{ type:'linear', position:'right', beginAtZero:true, title:{display:true,text:'Revenue (₹)'}, grid:{drawOnChartArea:false} }
        }
    }
});

const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx, { type: 'pie',
    data: {
        labels: ['Confirmed', 'Cancelled', 'Pending'],
        datasets: [{ data: [<?= $status_counts['Confirmed'] ?? 0 ?>, <?= $status_counts['Cancelled'] ?? 0 ?>, <?= $status_counts['Pending'] ?? 0 ?>], backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'], borderColor: '#fff', borderWidth: 2 }]
    },
    options: { responsive:true, maintainAspectRatio:false }
});

// PDF Export
document.getElementById('generatePDF').addEventListener('click', function() {
    const reportSection = document.getElementById('reportSection');
    html2canvas(reportSection, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jspdf.jsPDF('p', 'mm', 'a4');
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = pdf.internal.pageSize.getHeight();
        const imgWidth = pdfWidth - 20;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight;
        let position = 10;
        let pageHeight = pdfHeight - 20;
        while (heightLeft > 0) {
            pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
            if (heightLeft > 0) pdf.addPage();
            position = -heightLeft + 10;
        }
        pdf.save('GoDrive_Admin_Report.pdf');
    });
});
</script>
</body>
</html>
