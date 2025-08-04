<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        .button-container { display: flex; justify-content: space-around; gap: 10px; margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9; }
        .dashboard-button { flex-grow: 1; padding: 15px; background-color: #007BFF; color: white; text-align: center; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s ease; }
        .dashboard-button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>

    <div class="button-container">
        <a href='appointments_list.php' class='dashboard-button'>All Appointments</a>
        <a href='doctors.php' class='dashboard-button'>Doctor List</a>
        <a href='patients.php' class='dashboard-button'>Patient List</a>
        <a href='add_schedule.php' class='dashboard-button'>Add Doctor Schedule</a>
        <a href='logout.php' class='dashboard-button'>Logout</a>
    </div>

    <h3>Welcome to your Admin Panel!</h3>
    <p>Use the buttons above to manage your website.</p>
</div>

</body>
</html>
<?php
$conn->close();
?>