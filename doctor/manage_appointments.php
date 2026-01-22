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
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'add') {
            // Add new appointment
            $patient_id = $_POST['patient_id'];
            $appointment_date = $_POST['appointment_date'];
            $status = $_POST['status'];

            $sql_add = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, status) 
                        VALUES ($patient_id, $doctor_id, '$appointment_date', '$status')";
            $conn->query($sql_add);
        } elseif ($action === 'edit') {
            // Edit appointment
            $appointment_id = $_POST['appointment_id'];
            $appointment_date = $_POST['appointment_date'];
            $status = $_POST['status'];

            $sql_edit = "UPDATE appointments SET appointment_date = '$appointment_date', status = '$status' 
                         WHERE id = $appointment_id AND doctor_id = $doctor_id";
            $conn->query($sql_edit);
        } elseif ($action === 'delete') {
            // Delete appointment
            $appointment_id = $_POST['appointment_id'];

            $sql_delete = "DELETE FROM appointments WHERE id = $appointment_id AND doctor_id = $doctor_id";
            $conn->query($sql_delete);
        }
    }
}

// Fetch appointments for the doctor
$sql = "SELECT a.id, p.patient_name, a.appointment_date, a.status 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.doctor_id = $doctor_id";
$result = $conn->query($sql);

// Fetch patients for adding new appointments
$sql_patients = "SELECT id, patient_name FROM patients";
$patients = $conn->query($sql_patients);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../assets/css/manage_appointments.css">
</head>
<body>
    <h1>Manage Appointments</h1>

    <!-- Add Appointment Form -->
    <h2>Add Appointment</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label for="patient_id">Select Patient:</label>
        <select name="patient_id" required>
            <?php while ($row = $patients->fetch_assoc()) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
            <?php } ?>
        </select><br>
        <label for="appointment_date">Appointment Date:</label>
        <input type="date" name="appointment_date" required><br>
        <label for="status">Status:</label>
        <select name="status" required>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select><br>
        <button type="submit">Add Appointment</button>
    </form>

    <!-- Display Appointments -->
    <h2>Existing Appointments</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Appointment Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['appointment_date']; ?></td>
            <td><?php echo ucfirst($row['status']); ?></td>
            <td>
                <!-- Edit Appointment Form -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                    <input type="date" name="appointment_date" value="<?php echo $row['appointment_date']; ?>" required>
                    <select name="status" required>
                        <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                        <option value="confirmed" <?php if ($row['status'] == 'confirmed') echo 'selected'; ?>>Confirmed</option>
                        <option value="completed" <?php if ($row['status'] == 'completed') echo 'selected'; ?>>Completed</option>
                        <option value="cancelled" <?php if ($row['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit">Update</button>
                </form>

                <!-- Delete Appointment Form -->
                <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this appointment?');">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>