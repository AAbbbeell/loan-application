<?php
require 'db-config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$stmt = $conn->prepare("UPDATE loans SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    echo "Loan updated successfully";
} else {
    echo "Error updating loan";
}
?>