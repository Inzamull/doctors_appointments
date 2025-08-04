<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $doctor_id = $_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $doctor_id);

    if ($stmt->execute()) {
        header("Location: doctors.php?status=success");
        exit();
    } else {
        die("Error deleting record: " . $conn->error);
    }
    
    $stmt->close();
} else {
    header("Location: doctors.php?status=error");
    exit();
}

$conn->close();
?>