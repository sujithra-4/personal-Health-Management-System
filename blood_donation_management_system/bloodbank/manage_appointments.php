<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../db/db_connection.php';
$admin_id = $_SESSION['admin_id'];

// Fetch all appointments
$sql = "SELECT a.appointment_id, d.name AS donor_name, a.appointment_date, a.status 
        FROM Appointment a
        JOIN Donor d ON a.donor_id = d.donor_id
        ORDER BY a.appointment_date ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    // Update the appointment status
    $update_sql = "UPDATE Appointment SET status = :status WHERE appointment_id = :appointment_id";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->execute([':status' => $status, ':appointment_id' => $appointment_id]);

    echo "Appointment status updated successfully!";
    header("Refresh:0"); // Refresh the page to reflect changes
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../assets/css/manage_appointments.css">
</head>
<body>
    <header>
        <h1>Manage Appointments</h1>
    </header>
    <main>
        <table>
            <thead>
                <tr>
                    <th>Donor Name</th>
                    <th>Appointment Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?php echo htmlspecialchars($appointment['donor_name']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['appointment_id']; ?>">
                            <select name="status" required>
                                <option value="Scheduled" <?php if ($appointment['status'] == 'Scheduled') echo 'selected'; ?>>Scheduled</option>
                                <option value="Completed" <?php if ($appointment['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                <option value="Cancelled" <?php if ($appointment['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="bloodbank_dashboard.php" class="back-link">Back to Dashboard</a></p>
    </main>
</body>
</html>