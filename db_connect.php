<?php
$host = "localhost";
$user = "root";
$pass = "IHB76141";
$db = "doctor_appointment";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
