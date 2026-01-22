<?php
session_start();
if (!isset($_SESSION['donor_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch the donor's details
include '../db/db_connection.php';
$donor_id = $_SESSION['donor_id'];

$sql = "SELECT name FROM Donor WHERE donor_id = :donor_id";
$stmt = $conn->prepare($sql);
$stmt->execute([':donor_id' => $donor_id]);
$donor = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/donor_dashboard.css">
</head>
<body>
    <header>
        <h1>Donor Dashboard</h1>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </header>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($donor['name']); ?>!</h2>
        <div class="options">
            <a href="schedule_appointment.php">Schedule Appointment</a>
            <a href="track_donation_history.php">Track Donation History</a>
        </div>
    </div>
</body>
</html>