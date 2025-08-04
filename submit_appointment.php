<?php
session_start();
include 'db_connect.php';

$msg = '';
$error = '';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $error = "You must be logged in to book an appointment.";
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $doctor = trim($_POST['doctor'] ?? '');
    $date = $_POST['date'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    // Simple validation
    if (!$doctor || !$date || !$reason) {
        $error = "All fields are required.";
    } else {
        // Use prepared statement for security
        $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor, date, reason) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("isss", $user_id, $doctor, $date, $reason);
            if ($stmt->execute()) {
                $msg = "✅ Appointment booked successfully!";
            } else {
                $error = "❌ Error booking appointment: " . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        } else {
            $error = "❌ Database prepare failed: " . htmlspecialchars($conn->error);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #007bff;
        }
        .message {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }
        .error { background-color: #f8d7da; color: #721c24; }
        .success { background-color: #d4edda; color: #155724; }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #007bff;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            text-decoration: none;
            color: #007BFF;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book a Doctor's Appointment</h2>

    <?php if ($msg): ?>
        <div class="message success"><?= htmlspecialchars($msg) ?></div>
    <?php elseif ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="doctor">Doctor Name</label>
        <input type="text" id="doctor" name="doctor" required>

        <label for="date">Appointment Date</label>
        <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>">

        <label for="reason">Reason</label>
        <textarea id="reason" name="reason" rows="4" required></textarea>

        <button type="submit">Book Appointment</button>
    </form>

    <div class="back-link">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
