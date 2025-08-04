<?php

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';


if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $patient_id = $_GET['id'];
    
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $patient_id); // 'i' মানে integer

    if ($stmt->execute()) {
        
        header("Location: patients.php?status=success");
        exit();
    } else {
        
        die("Error deleting record: " . $conn->error);
    }
    
    $stmt->close();
} else {
    
    header("Location: patients.php?status=error");
    exit();
}

$conn->close();
?>