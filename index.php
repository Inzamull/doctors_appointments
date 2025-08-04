<?php
session_start();
include 'db_connect.php';

$msg = $error = "";

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['login_email'];
    $password = $_POST['login_password'];

    $query = "SELECT * FROM users WHERE email=? AND password=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $row['name'];
        $_SESSION['user_id'] = $row['id']; // store user id!
        $msg = "Login successful!";
    } else {
        $error = "Invalid email or password!";
    }
}

// Handle registration
if (isset($_POST['register'])) {
    $name = $_POST['reg_name'];
    $email = $_POST['reg_email'];
    $password = $_POST['reg_password'];

    // Check if user exists
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $error = "User already exists!";
    } else {
        $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $name, $email, $password);
        if ($insert->execute()) {
            $msg = "Registration successful! Please login.";
        } else {
            $error = "Registration failed!";
        }
    }
}

// Handle appointment booking
if (isset($_POST['book']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $reason = $_POST['reason'];

    // Get doctor name from doctors table
    $stmt = $conn->prepare("SELECT name FROM doctors WHERE id=?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $doctor_name = "";
    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
        $doctor_name = $row['name'];
    } else {
        $error = "Invalid doctor selected.";
    }

    if (empty($error)) {
        $insert = $conn->prepare("INSERT INTO appointments (user_id, doctor, date, reason) VALUES (?, ?, ?, ?)");
        $insert->bind_param("isss", $user_id, $doctor_name, $date, $reason);
        if ($insert->execute()) {
            $msg = "Appointment booked successfully!";
        } else {
            $error = "Failed to book appointment.";
        }
    }
}

// Fetch doctors for dropdown
$doctors = $conn->query("SELECT id, name, specialty FROM doctors");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Appointment System</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: auto; }
        input, select, textarea, button { width: 100%; padding: 10px; margin: 8px 0; }
        .hidden { display: none; }
        .option-btn { padding: 12px 25px; margin: 15px 5px; font-size: 18px; cursor: pointer; }
        .msg { color: green; }
        .error { color: red; }
    </style>
    <script>
        function showForm(formName) {
            document.getElementById('welcome').style.display = 'none';
            document.getElementById('loginForm').style.display = (formName === 'login') ? 'block' : 'none';
            document.getElementById('registerForm').style.display = (formName === 'register') ? 'block' : 'none';
        }
        function showWelcome() {
            document.getElementById('welcome').style.display = 'block';
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'none';
        }
    </script>
</head>
<body>

<h2>Doctor Appointment System</h2>

<?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>

<?php if (!isset($_SESSION['email'])): ?>

    <div id="welcome">
        <p>Please choose:</p>
        <button class="option-btn" onclick="showForm('login')">Login</button>
        <button class="option-btn" onclick="showForm('register')">Register</button>
    </div>

    <div id="loginForm" class="hidden">
        <h3>Login</h3>
        <form method="POST">
            <input type="email" name="login_email" placeholder="Email" required>
            <input type="password" name="login_password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <button onclick="showWelcome()">Back</button>
    </div>

    <div id="registerForm" class="hidden">
        <h3>Register</h3>
        <form method="POST">
            <input type="text" name="reg_name" placeholder="Name" required>
            <input type="email" name="reg_email" placeholder="Email" required>
            <input type="password" name="reg_password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <button onclick="showWelcome()">Back</button>
    </div>

<?php else: ?>

    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong> | <a href="logout.php">Logout</a></p>
    
    <a href="dashboard.php" style="
        display: inline-block;
        padding: 10px 20px;
        margin-top: 15px;
        background-color: #007bff;
        color: white;
        text-align: center;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
    ">Go to Dashboard</a>

    <hr>

    <h3>Book Appointment</h3>
    <form method="POST">
        <label for="doctor_id">Choose Doctor:</label>
        <select name="doctor_id" id="doctor_id" required>
            <option value="">-- Select Doctor --</option>
            <?php while($doc = $doctors->fetch_assoc()): ?>
                <option value="<?= $doc['id'] ?>">
                    <?= htmlspecialchars($doc['name']) ?> (<?= htmlspecialchars($doc['specialty']) ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label for="date">Choose Date:</label>
        <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>">
        <label for="reason">Reason for Appointment:</label>
        <textarea name="reason" id="reason" rows="4" required></textarea>

        <button type="submit" name="book" style="background-color: #007bff; color: white;">Book Appointment</button>
    </form>

<?php endif; ?>

</body>
</html>
