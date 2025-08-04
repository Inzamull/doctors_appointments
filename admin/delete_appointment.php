<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';


if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $appointment_id = $_GET['id'];
    
    
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $appointment_id); // 'i' indicates integer type

    if ($stmt->execute()) {
        
        header("Location: appointments_list.php?status=success");
        exit();
    } else {
        
        die("Error deleting record: " . $conn->error);
    }
    
    $stmt->close();
} else {
    
    header("Location: appointments_list.php?status=error");
    exit();
}

$conn->close();
?>