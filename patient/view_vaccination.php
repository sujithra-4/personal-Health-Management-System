<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_SESSION['user']['id'];

// Fetch vaccination records
$sql = "SELECT v.vaccination, v.created_at, d.doctor_name 
        FROM vaccinations v 
        JOIN doctors d ON v.doctor_id = d.id 
        WHERE v.patient_id = $patient_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Vaccinations</title>
    <link rel="stylesheet" href="../assets/css/view_vaccinations.css">
</head>
<body>
    <h1>Vaccination Records</h1>
    <table>
        <tr>
            <th>Doctor</th>
            <th>Vaccination</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['vaccination']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>