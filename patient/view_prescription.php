<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_SESSION['user']['id'];

// Fetch prescriptions
$sql = "SELECT p.prescription, p.created_at, d.doctor_name 
        FROM prescriptions p 
        JOIN doctors d ON p.doctor_id = d.id 
        WHERE p.patient_id = $patient_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Prescriptions</title>
    <link rel="stylesheet" href="../assets/css/view_prescriptions.css">
</head>
<body>
    <h1>Prescriptions</h1>
    <table>
        <tr>
            <th>Doctor</th>
            <th>Prescription</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>