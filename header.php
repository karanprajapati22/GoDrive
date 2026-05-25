<?php
//session_start();
include("db.php");

// Get user info & wallet balance
$user_id = $_SESSION['user_id'] ?? 0;
$fullname = $_SESSION['fullname'] ?? 'Guest';
$balance = 0;
if ($user_id) {
    $result = $conn->query("SELECT balance FROM wallets WHERE user_id = $user_id");
    if ($row = $result->fetch_assoc()) {
        $balance = $row['balance'];
    }
}
?>
<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
.navbar-custom {
    background: linear-gradient(90deg, #e8f1fd 70%, #f4fbfe 100%);
    box-shadow: 0 4px 12px rgba(52, 130, 242, 0.03);
    backdrop-filter: blur(2px);
}
.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
    color: #2693e6 !important;
    display: flex;
    align-items: center;
    letter-spacing: .01em;
}
.navbar-brand img {
    height: 40px;
    margin-right: 10px;
    filter: drop-shadow(0 1px 2px #50a4e239);
}
.nav-link {
    font-weight: 500;
    color: #2473c7 !important;
    margin: 0 8px;
    border-radius: 7px;
    transition: background 0.12s;
}
.nav-link.active, .nav-link:hover {
    color: #fff !important;
    background: linear-gradient(93deg, #45b6ff 66%, #8fd7fd 100%);
}
.wallet-info {
    font-weight: 500;
    color: #18b1a7;
    background: #e6f3ff;
    border-radius: 8px;
    padding: 2px 11px 2px 8px;
    margin-right: 9px;
    font-size: 1em;
    letter-spacing: .01em;
}
.btn-topup {
    margin-right: 9px;
    font-size: .91rem;
    font-weight:500;
    border-radius:8px;
}
.btn-logout {
    margin-left: 12px;
    font-size: .96em;
    font-weight: 600;
    border-radius: 8px;
}
.user-name-box {
    font-weight: 600;
    color: #3082ca;
    background: #eaf7ff;
    border-radius: 8px;
    padding: 4px 13px 4px 10px;
    margin-right: 6px;
    display: flex;
    align-items: center;
    font-size: .96em;
    letter-spacing: .01em;
}
@media (max-width:991px) {
    .wallet-info, .btn-topup, .user-name-box { margin-right: 4px;}
    .btn-logout { margin-left:5px;}
}
</style>

<nav class="navbar navbar-expand-lg navbar-custom py-2">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="home.php">
            <img src="car_uploads/img/logo.png" alt="GoDrive Logo"> GoDrive
        </a>
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Nav Links -->
        <div class="collapse navbar-collapse justify-content-center" id="navMenu">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF'])=='home.php'?' active':'';?>" href="home.php"><i class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF'])=='car_list.php'?' active':'';?>" href="car_list.php"><i class="bi bi-car-front me-1"></i>Car List</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF'])=='about_us.php'?' active':'';?>" href="about_us.php"><i class="bi bi-info-circle me-1"></i>About Us</a></li>
                <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF'])=='contact_us.php'?' active':'';?>" href="contact_us.php"><i class="bi bi-envelope me-1"></i>Contact</a></li>
                <?php if ($user_id): ?>
                    <li class="nav-item"><a class="nav-link<?= basename($_SERVER['PHP_SELF'])=='my_bookings.php'?' active':'';?>" href="my_bookings.php"><i class="bi bi-calendar-check me-1"></i>My Bookings</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <!-- Wallet, User, Auth Controls -->
        <div class="d-flex align-items-center">
            <?php if ($user_id): ?>
                <!-- Topup Button -->
                <form method="POST" action="wallet_topup_form.php" class="d-inline">
                    <button class="btn btn-outline-success btn-sm btn-topup" type="submit">
                        <i class="bi bi-plus-circle"></i> Add ₹
                    </button>
                </form>
                <!-- Wallet Display -->
                <span class="wallet-info">💼 ₹<?= number_format($balance, 2) ?></span>
                <!-- User Name (no dropdown) -->
                <span class="user-name-box"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($fullname) ?></span>
                <!-- Logout Button -->
                <a class="btn btn-danger btn-logout" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            <?php else: ?>
                <a class="nav-link" href="user_login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                <a class="nav-link" href="user_register.php"><i class="bi bi-pencil-square me-1"></i>Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
