<?php
session_start();
require 'db-config.php';

$user_id = $_SESSION['user_id'];
$amount = $_POST['amount'];

$stmt = $conn->prepare("INSERT INTO loans (user_id, amount) VALUES (?, ?)");
$stmt->bind_param("id", $user_id, $amount);

if ($stmt->execute()) {
    header("Location: user-dashboard.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>