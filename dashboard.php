<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9f0f4;
            padding: 40px;
        }
        .dashboard {
            background: #fff;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
        }
        h2 {
            color: #4CAF50;
            margin-bottom: 30px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin: 15px 0;
        }
        a {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            display: inline-block;
            transition: background 0.3s ease;
             width: 250px;
            text-align: center;
        }
        a:hover {
            background: #007bff;
        }
    </style>
</head>
<body>

<div class="dashboard">
  <h1 style="color: #007bff;">Welcome to Your Dashboard</h1>
    <ul>
        <li><a href="submit_appointment.php">📅 Book New Appointment</a></li>
        <li><a href="view_previous.php">📖 View Previous Appointments</a></li>
        <li><a href="doctor_schedule.php">🩺 View Doctor Schedule</a></li>
        <a href="index.php">← 🏠Retrun to Home</a>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
    
</div>


</body>
</html>
