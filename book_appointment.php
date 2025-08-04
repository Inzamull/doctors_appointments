<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "Please log in first.";
    exit;
}

$user_id = $_SESSION['user_id'];
$doctor_id = $_POST['doctor_id'];
$reason = $_POST['reason'];

$stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor_id, reason) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $doctor_id, $reason);

if ($stmt->execute()) {
    echo "✅ Appointment booked successfully. <a href='dashboard.php'>Back to Dashboard</a>";
} else {
    echo "❌ Failed to book appointment.";
}
?>
