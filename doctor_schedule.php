<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$msg = "";

// Fetch all schedules for display
$schedules_query = "SELECT d.name AS doctor_name, d.specialization, s.day, s.time_slot FROM schedules s JOIN doctors d ON s.doctor_id = d.id ORDER BY d.name, s.day";
$schedules_result = $conn->query($schedules_query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Doctor Schedules</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; }
        .section { margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>View Doctor Schedules</h2>
    <p><a href="index.php">Back to Home</a></p>

    <div class="section">
        <h3>Existing Doctors and Schedules</h3>
        <?php if ($schedules_result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Day</th>
                        <th>Time Slot</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $schedules_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($row['specialization']) ?></td>
                            <td><?= htmlspecialchars($row['day']) ?></td>
                            <td><?= htmlspecialchars($row['time_slot']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No doctors or schedules have been added yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>