<?php
session_start();
include 'db_connect.php';

$doctors = $conn->query("SELECT id, name, specialty FROM doctors");
?>

<!-- Optional: Add Bootstrap for styling -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<div class="container mt-5">
    <h2>Book an Appointment</h2>

    <form action="book_appointment.php" method="POST">
        <!-- Doctor selection -->
        <div class="form-group">
            <label for="doctor_id">Choose Doctor</label>
            <select name="doctor_id" id="doctor_id" class="form-control" required>
                <option value="">Select doctor</option>
                <?php while($doc = $doctors->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($doc['id']) ?>">
                        <?= htmlspecialchars($doc['name']) ?> (<?= htmlspecialchars($doc['specialty']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Reason -->
        <div class="form-group">
            <label for="reason">Reason for Appointment</label>
            <textarea name="reason" id="reason" class="form-control" required></textarea>
        </div>

        <!-- Schedule Box -->
        <div id="schedule-box" class="mt-3 p-3 border rounded bg-light" style="display: none;">
            <strong>Available Schedules:</strong>
            <ul id="schedule-list" class="list-group list-group-flush mt-2"></ul>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Book Appointment</button>
    </form>
</div>

<!-- JS for schedule fetching -->
<script>
document.getElementById('doctor_id').addEventListener('change', function() {
    const doctorId = this.value;
    const scheduleBox = document.getElementById('schedule-box');
    const scheduleList = document.getElementById('schedule-list');
    scheduleList.innerHTML = '';

    if (doctorId !== '') {
        scheduleBox.style.display = 'block';
        scheduleList.innerHTML = '<li class="list-group-item">Loading...</li>';

        fetch('get_schedule.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'doctor_id=' + encodeURIComponent(doctorId)
        })
        .then(response => response.json())
        .then(data => {
            scheduleList.innerHTML = '';
            if (data.length > 0) {
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.textContent = item.day + ' - ' + item.time;
                    scheduleList.appendChild(li);
                });
            } else {
                scheduleList.innerHTML = '<li class="list-group-item text-muted">No schedules found.</li>';
            }
        })
        .catch(err => {
            scheduleBox.style.display = 'none';
            console.error('Error:', err);
        });
    } else {
        scheduleBox.style.display = 'none';
    }
});
</script>
