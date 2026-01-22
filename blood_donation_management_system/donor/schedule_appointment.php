<?php
session_start();
if (!isset($_SESSION['donor_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../db/db_connection.php';

if (isset($_POST['schedule'])) {
    $donor_id = $_SESSION['donor_id'];
    $appointment_date = $_POST['appointment_date'];

    // Insert appointment with default status as 'Scheduled'
    $sql = "INSERT INTO Appointment (donor_id, appointment_date) VALUES (:donor_id, :appointment_date)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':donor_id' => $donor_id, ':appointment_date' => $appointment_date]);

    $message = "Appointment scheduled successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Appointment</title>
    <link rel="stylesheet" href="../assets/css/schedule_appointment.css">
</head>
<body>
    <div class="form-container">
        <h2>Schedule Appointment</h2>
        <?php if (isset($message)): ?>
            <p class="success-message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="appointment_date">Appointment Date:</label>
            <input type="datetime-local" id="appointment_date" name="appointment_date" required>
            <button type="submit" name="schedule">Schedule</button>
        </form>
        <p><a href="donor_dashboard.php" class="back-link">Back to Dashboard</a></p>
    </div>
</body>
</html>