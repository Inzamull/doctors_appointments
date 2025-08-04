<?php
session_start();
include 'db_connect.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = $error = "";

// Fetch the user's previous appointments from the database
$query = "SELECT doctor, date, reason FROM appointments WHERE user_id = ? ORDER BY date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Previous Appointments</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .back-btn { display: inline-block; padding: 10px 20px; margin-top: 20px; text-decoration: none; background-color: #007bff; color: white; border-radius: 5px; }
    </style>
</head>
<body>

    <h2>Previous Appointments</h2>

    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong> | <a href="logout.php">Logout</a></p>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Doctor's Name</th>
                    <th>Date</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['doctor']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['reason']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have no previous appointments.</p>
    <?php endif; ?>
    <a href="dashboard.php" class="back-btn">Return to Dashboard</a>
    <a href="index.php" class="back-btn">Return to Home</a>
    

</body>
</html>