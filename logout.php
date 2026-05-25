<?php
session_start();
session_unset(); // clear all session variables
session_destroy(); // destroy the session

// Redirect to home or login page
header("Location: home.php");
exit;
?>
