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
        $record = $_POST['record'];

        // Add new health record
        $sql_add = "INSERT INTO health_records (patient_id, doctor_id, record) 
                    VALUES ('$patient_id', '$doctor_id', '$record')";
        if ($conn->query($sql_add) === TRUE) {
            echo "Health record added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'edit') {
        $record_id = $_POST['record_id'];
        $record = $_POST['record'];

        // Edit health record
        $sql_edit = "UPDATE health_records SET record = '$record' WHERE id = '$record_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_edit) === TRUE) {
            echo "Health record updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'delete') {
        $record_id = $_POST['record_id'];

        // Delete health record
        $sql_delete = "DELETE FROM health_records WHERE id = '$record_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "Health record deleted successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Fetch health records
$sql_records = "SELECT hr.id, p.patient_name, hr.record 
                FROM health_records hr 
                JOIN patients p ON hr.patient_id = p.id 
                WHERE hr.doctor_id = '$doctor_id'";
$records = $conn->query($sql_records);

// Fetch patients
$sql_patients = "SELECT id, patient_name FROM patients";
$patients = $conn->query($sql_patients);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Health Records</title>
    <link rel="stylesheet" href="../assets/css/manage_health_records.css">
</head>
<body>
    <h1>Manage Health Records</h1>

    <!-- Add Health Record -->
    <h2>Add Health Record</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <?php while ($row = $patients->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
            <?php } ?>
        </select><br>
        <label for="record">Health Record:</label>
        <textarea name="record" required></textarea><br>
        <button type="submit">Add Record</button>
    </form>

    <!-- Display Health Records -->
    <h2>Health Records</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Record</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $records->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['record']; ?></td>
            <td>
                <!-- Edit Record -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                    <textarea name="record" required><?php echo $row['record']; ?></textarea>
                    <button type="submit">Update</button>
                </form>

                <!-- Delete Record -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="record_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>