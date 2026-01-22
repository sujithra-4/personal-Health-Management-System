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
        $vaccination = $_POST['vaccination'];

        // Add new vaccination record
        $sql_add = "INSERT INTO vaccinations (patient_id, doctor_id, vaccination) 
                    VALUES ('$patient_id', '$doctor_id', '$vaccination')";
        if ($conn->query($sql_add) === TRUE) {
            echo "<p style='color: green;'>Vaccination record added successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error adding vaccination record: " . $conn->error . "</p>";
        }
    } elseif ($action === 'edit') {
        $vaccination_id = $_POST['vaccination_id'];
        $vaccination = $_POST['vaccination'];

        // Edit vaccination record
        $sql_edit = "UPDATE vaccinations SET vaccination = '$vaccination' 
                     WHERE id = '$vaccination_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_edit) === TRUE) {
            echo "<p style='color: green;'>Vaccination record updated successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error updating vaccination record: " . $conn->error . "</p>";
        }
    } elseif ($action === 'delete') {
        $vaccination_id = $_POST['vaccination_id'];

        // Delete vaccination record
        $sql_delete = "DELETE FROM vaccinations WHERE id = '$vaccination_id' AND doctor_id = '$doctor_id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "<p style='color: green;'>Vaccination record deleted successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error deleting vaccination record: " . $conn->error . "</p>";
        }
    }
}

// Fetch vaccination records
$sql_vaccinations = "SELECT v.id, p.patient_name, v.vaccination 
                     FROM vaccinations v 
                     JOIN patients p ON v.patient_id = p.id 
                     WHERE v.doctor_id = '$doctor_id'";
$vaccinations = $conn->query($sql_vaccinations);

// Fetch patients for adding new vaccination records
$sql_patients = "SELECT id, patient_name FROM patients";
$patients = $conn->query($sql_patients);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Vaccinations</title>
    <link rel="stylesheet" href="../assets/css/manage_vaccinations.css">
</head>
<body>
    <h1>Manage Vaccinations</h1>

    <!-- Add Vaccination Record -->
    <h2>Add Vaccination Record</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <?php while ($row = $patients->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
            <?php } ?>
        </select><br>
        <label for="vaccination">Vaccination:</label>
        <textarea name="vaccination" required></textarea><br>
        <button type="submit">Add Record</button>
    </form>

    <!-- Display Vaccination Records -->
    <h2>Vaccination Records</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Vaccination</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $vaccinations->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['vaccination']; ?></td>
            <td>
                <!-- Edit Vaccination Record -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="vaccination_id" value="<?php echo $row['id']; ?>">
                    <textarea name="vaccination" required><?php echo $row['vaccination']; ?></textarea>
                    <button type="submit">Update</button>
                </form>

                <!-- Delete Vaccination Record -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="vaccination_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>