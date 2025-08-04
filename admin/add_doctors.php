<?php
// Display PHP errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session and check if admin is logged in
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../db_connect.php';
$conn->set_charset("utf8mb4"); // Ensure Unicode support

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['name']) && !empty($_POST['specialization']) && !empty($_POST['phone'])) {
        $name = trim($_POST['name']);
        $specialization = trim($_POST['specialization']);
        $phone = trim($_POST['phone']);

        // Basic phone number validation
        if (!preg_match('/^\d{10,15}$/', $phone)) {
            $error = "Invalid phone number format. Use 10-15 digits.";
        } else {
            $sql = "INSERT INTO doctors (name, specialization, phone) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sss", $name, $specialization, $phone);
                if ($stmt->execute()) {
                    header("Location: doctors.php?status=success");
                    exit();
                } else {
                    $error = "Error executing query: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error = "Database prepare failed: " . $conn->error;
            }
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Doctor</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #007BFF; text-decoration: none; }
        .error { color: red; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div style="color: green; text-align: center; margin-top: 20px;">
        Doctor added successfully!
    </div>
<?php endif; ?>

<body>
    <div class="form-container">
        <h2>Add New Doctor</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Doctor Name" required>
            <select name="specialization" required>
                <option value="" disabled selected>Select Specialization</option>
                <option value="Cardiologist">Cardiologist</option>
                <option value="Dermatologist">Dermatologist</option>
                <option value="Neurologist">Neurologist</option>
                <option value="Pediatrician">Pediatrician</option>
                <option value="Oncologist">Oncologist</option>
                <option value="Orthopedic Surgeon">Orthopedic Surgeon</option>
                <option value="Gynecologist">Gynecologist</option>
                <option value="Urologist">Urologist</option>
                <option value="ENT Specialist">ENT Specialist</option>
                <option value="Psychiatrist">Psychiatrist</option>
                <option value="General Physician">General Physician</option>
            </select>
            <input type="text" name="phone" placeholder="Phone Number (10-15 digits)" required>
            <button type="submit">Add Doctor</button>
        </form>
        <a href="doctors.php" class="back-link">&larr; Back to Doctor List</a>
    </div>
</body>
<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div style="color: green; text-align: center;">Doctor added successfully!</div>
<?php endif; ?>

</html>

<?php
$conn->close();
?>
