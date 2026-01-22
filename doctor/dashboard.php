<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../login.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/doctor_dashboard.css">
</head>
<body>
    <h1>Welcome, Dr. <?php echo $user['doctor_name']; ?>!</h1>
    <nav>
        <a href="manage_appointments.php">Manage Appointments</a>
        <a href="manage_healthrecord.php">Manage Health Records</a>
        <a href="manage_labreports.php">Manage Lab Reports</a>
        <a href="manage_prescription.php">Manage Prescriptions</a>
        <a href="manage_vaccination.php">Manage Vaccinations</a>
        <a href="../logout.php">Logout</a>
    </nav>
</body>
</html>