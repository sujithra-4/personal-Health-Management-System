<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="../assets/css/patient_dashboard.css">
</head>
<body>
    <h1>Welcome, <?php echo $user['patient_name']; ?>!</h1>
    <nav>
        <a href="book_appointment.php">Book Appointment</a>
        <a href="view_healthrecord.php">View Health Records</a>
        <a href="view_labreport.php">View Lab Reports</a>
        <a href="view_prescription.php">View Prescriptions</a>
        <a href="view_vaccination.php">View Vaccinations</a>
        <a href="../logout.php">Logout</a>
    </nav>
</body>
</html>