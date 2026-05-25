<?php
session_start();
$conn = new mysqli("localhost", "root", "", "godrive",3307);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['msg'] = "Message deleted successfully!";
}

header("Location: contact_messages.php");
exit;
