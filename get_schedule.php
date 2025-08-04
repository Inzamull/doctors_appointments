<?php
header('Content-Type: application/json');
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doctor_id'])) {
    $doctor_id = intval($_POST['doctor_id']);

    $stmt = $conn->prepare("SELECT day, time FROM schedules WHERE doctor_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $schedules = [];
        while ($row = $result->fetch_assoc()) {
            $schedules[] = [
                'day' => $row['day'],
                'time' => $row['time']
            ];
        }

        echo json_encode($schedules);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
