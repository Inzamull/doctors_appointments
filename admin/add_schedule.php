<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';

// Fetch a list of doctors from the `doctors` table to populate the dropdown
$doctors_result = $conn->query("SELECT id, name FROM doctors");
if (!$doctors_result) {
    die("Error fetching doctors: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $day = $_POST['available_day'];
    $slot = $_POST['time_slot'];

    // Use a prepared statement to prevent SQL injection
    $sql = "INSERT INTO doctor_schedule (doctor_id, available_day, time_slot) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $doctor_id, $day, $slot);

    if ($stmt->execute()) {
        echo "Schedule added successfully! <a href='dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor Schedule</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #007BFF; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Doctor Schedule</h2>
        <form method="POST">
            <select name="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php
                while ($doctor = $doctors_result->fetch_assoc()) {
                    echo "<option value='{$doctor['id']}'>" . htmlspecialchars($doctor['name']) . "</option>";
                }
                ?>
            </select>
            
            <select name="available_day" required>
                <option value="">Select Day</option>
                <option value="Sunday">Sunday</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
            </select>
            
            <input type="text" name="time_slot" placeholder="Time Slot (e.g., 9am - 1pm)" required>
            <button type="submit">Add Schedule</button>
        </form>
        <a href='dashboard.php' class='back-link'>&larr; Back to Dashboard</a>
    </div>
</body>
</html>
<?php
$conn->close();
?>