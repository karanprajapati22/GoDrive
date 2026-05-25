<?php
$conn = new mysqli("localhost", "root", "", "godrive",3307);
$password = password_hash("admin123", PASSWORD_DEFAULT);
$conn->query("INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@gmail.com', '$password')");
echo "Admin inserted.";
?>
