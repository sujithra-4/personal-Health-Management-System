<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];

    // Insert new appointment
    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) 
            VALUES ($patient_id, $doctor_id, '$appointment_date', 'pending')";
    if ($conn->query($sql) === TRUE) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch doctors
$sql_doctors = "SELECT * FROM doctors";
$doctors = $conn->query($sql_doctors);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../assets/css/book_appointments.css">
</head>
<body>
    <h1>Book Appointment</h1>
    <form method="POST">
        <label for="doctor_id">Select Doctor:</label>
        <select name="doctor_id" required>
            <?php while ($row = $doctors->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['doctor_name']; ?> - <?php echo $row['specialization']; ?></option>
            <?php } ?>
        </select><br>
        <label for="appointment_date">Appointment Date:</label>
        <input type="date" name="appointment_date" required><br>
        <button type="submit">Book Appointment</button>
    </form>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>