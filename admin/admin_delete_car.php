<?php include("../db.php");
$id = $_GET['id'];
$conn->query("DELETE FROM cars WHERE car_id = $id");
header("Location: admin_manage_cars.php");
exit;
