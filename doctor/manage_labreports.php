<?php
session_start();
include('../config/database.php');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'doctor') {
    header('Location: ../login.php');
    exit;
}

$doctor_id = $_SESSION['user']['id'];

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add') {
        $patient_id = $_POST['patient_id'];
        $report = $_POST['report'];

        // Add new lab report
        $sql_add = "INSERT INTO lab_reports (patient_id, doctor_id, report) 
                    VALUES ('$patient_id', '$doctor_id', '$report')";
        if ($conn->query($sql_add) === TRUE) {
            echo "Lab report added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'edit') {
        $report_id = $_POST['report_id'];
        $report = $_POST['report'];

        // Edit lab report
        $sql_edit = "UPDATE lab_reports SET report = '$report' WHERE id = '$report_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_edit) === TRUE) {
            echo "Lab report updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'delete') {
        $report_id = $_POST['report_id'];

        // Delete lab report
        $sql_delete = "DELETE FROM lab_reports WHERE id = '$report_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "Lab report deleted successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Fetch lab reports
$sql_reports = "SELECT lr.id, p.patient_name, lr.report 
                FROM lab_reports lr 
                JOIN patients p ON lr.patient_id = p.id 
                WHERE lr.doctor_id = '$doctor_id'";
$reports = $conn->query($sql_reports);

// Fetch patients
$sql_patients = "SELECT id, patient_name FROM patients";
$patients = $conn->query($sql_patients);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Lab Reports</title>
    <link rel="stylesheet" href="../assets/css/manage_lab_reports.css">
</head>
<body>
    <h1>Manage Lab Reports</h1>

    <!-- Add Lab Report -->
    <h2>Add Lab Report</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <?php while ($row = $patients->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
            <?php } ?>
        </select><br>
        <label for="report">Lab Report:</label>
        <textarea name="report" required></textarea><br>
        <button type="submit">Add Report</button>
    </form>

    <!-- Display Lab Reports -->
    <h2>Lab Reports</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Lab Report</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $reports->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['report']; ?></td>
            <td>
                <!-- Edit Report -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="report_id" value="<?php echo $row['id']; ?>">
                    <textarea name="report" required><?php echo $row['report']; ?></textarea>
                    <button type="submit">Update</button>
                </form>

                <!-- Delete Report -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="report_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this report?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>