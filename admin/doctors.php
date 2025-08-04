<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';

// SQL query now selects 'id' to be used for deleting records
$sql = "SELECT id, name, specialization, phone FROM doctors ORDER BY id ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor List</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        .top-links { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .back-link { text-decoration: none; color: #007BFF; font-weight: bold; }
        .add-btn { background-color: #28a745; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .add-btn:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e9ecef; color: #333; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .delete-btn:hover { background-color: #c82333; }
    </style>
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this doctor?")) {
                window.location.href = 'delete_doctor_list.php?id=' + id;
            }
        }
    </script>
</head>
<body>
<div class="container">
    <div class="top-links">
        <a href="dashboard.php" class="back-link">&larr; Back to Dashboard</a>
        <a href="add_doctors.php" class="add-btn">Add New Doctor</a>
    </div>
    <h2>Doctor List</h2>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>Serial No.</th><th>Name</th><th>Specialization</th><th>Phone</th><th>Action</th></tr></thead>";
        echo "<tbody>";
        
        $serial_number = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $serial_number . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['specialization']) . "</td>";
            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
            
            // The onclick function now correctly uses the database 'id'
            echo "<td><a href='#' onclick='confirmDelete(" . htmlspecialchars($row['id']) . ")' class='delete-btn'>Delete</a></td>";
            echo "</tr>";
            $serial_number++;
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>No doctors found.</p>";
    }
    $conn->close();
    ?>
</div>
</body>
</html>