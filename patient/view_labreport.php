<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_SESSION['user']['id'];

// Fetch lab reports
$sql = "SELECT lr.report, lr.created_at, d.doctor_name 
        FROM lab_reports lr 
        JOIN doctors d ON lr.doctor_id = d.id 
        WHERE lr.patient_id = $patient_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Lab Reports</title>
    <link rel="stylesheet" href="../assets/css/view_lab_reports.css">
</head>
<body>
    <h1>Lab Reports</h1>
    <table>
        <tr>
            <th>Doctor</th>
            <th>Report</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['report']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>