<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_SESSION['user']['id'];

// Fetch health records
$sql = "SELECT hr.record, hr.created_at, d.doctor_name 
        FROM health_records hr 
        JOIN doctors d ON hr.doctor_id = d.id 
        WHERE hr.patient_id = $patient_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Health Records</title>
    <link rel="stylesheet" href="../assets/css/view_health_records.css">
</head>
<body>
    <h1>Health Records</h1>
    <table>
        <tr>
            <th>Doctor</th>
            <th>Record</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['record']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>