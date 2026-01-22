<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch admin details
include '../db/db_connection.php';
$admin_id = $_SESSION['admin_id'];

$sql = "SELECT name, blood_bank_name FROM BloodBankAdmin WHERE admin_id = :admin_id";
$stmt = $conn->prepare($sql);
$stmt->execute([':admin_id' => $admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Bank Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin_dashboard.css">
</head>
<body>
    <header>
        <h1>Blood Bank Admin Dashboard</h1>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </header>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($admin['name']); ?>!</h2>
        <p>Blood Bank: <?php echo htmlspecialchars($admin['blood_bank_name']); ?></p>
        <div class="options">
            <a href="manage_appointments.php">Manage Appointments</a>
            <a href="manage_inventory.php">Manage Blood Inventory</a>
            <a href="issue_blood.php">Issue Blood to Hospitals</a>
        </div>
    </div>
</body>
</html>