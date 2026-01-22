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
        $prescription = $_POST['prescription'];

        // Add new prescription
        $sql_add = "INSERT INTO prescriptions (patient_id, doctor_id, prescription) 
                    VALUES ('$patient_id', '$doctor_id', '$prescription')";
        if ($conn->query($sql_add) === TRUE) {
            echo "Prescription added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'edit') {
        $prescription_id = $_POST['prescription_id'];
        $prescription = $_POST['prescription'];

        // Edit prescription
        $sql_edit = "UPDATE prescriptions SET prescription = '$prescription' WHERE id = '$prescription_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_edit) === TRUE) {
            echo "Prescription updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === 'delete') {
        $prescription_id = $_POST['prescription_id'];

        // Delete prescription
        $sql_delete = "DELETE FROM prescriptions WHERE id = '$prescription_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "Prescription deleted successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Fetch prescriptions
$sql_prescriptions = "SELECT pr.id, p.patient_name, pr.prescription 
                      FROM prescriptions pr 
                      JOIN patients p ON pr.patient_id = p.id 
                      WHERE pr.doctor_id = '$doctor_id'";
$prescriptions = $conn->query($sql_prescriptions);

// Fetch patients
$sql_patients = "SELECT id, patient_name FROM patients";
$patients = $conn->query($sql_patients);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Prescriptions</title>
    <link rel="stylesheet" href="../assets/css/manage_prescriptions.css">
</head>
<body>
    <h1>Manage Prescriptions</h1>

    <!-- Add Prescription -->
    <h2>Add Prescription</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <?php while ($row = $patients->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
            <?php } ?>
        </select><br>
        <label for="prescription">Prescription:</label>
        <textarea name="prescription" required></textarea><br>
        <button type="submit">Add Prescription</button>
    </form>

    <!-- Display Prescriptions -->
    <h2>Prescriptions</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Prescription</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $prescriptions->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
            <td>
                <!-- Edit Prescription -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="prescription_id" value="<?php echo $row['id']; ?>">
                    <textarea name="prescription" required><?php echo $row['prescription']; ?></textarea>
                    <button type="submit">Update</button>
                </form>

                <!-- Delete Prescription -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="prescription_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this prescription?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>