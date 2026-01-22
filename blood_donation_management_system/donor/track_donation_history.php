<?php
session_start();
if (!isset($_SESSION['donor_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../db/db_connection.php';
$donor_id = $_SESSION['donor_id'];

$sql = "SELECT donation_date, blood_quantity FROM DonationHistory WHERE donor_id = :donor_id ORDER BY donation_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([':donor_id' => $donor_id]);
$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation History</title>
    <link rel="stylesheet" href="../assets/css/donation_history.css">
</head>
<body>
    <header>
        <h1>Donation History</h1>
    </header>
    <main>
        <table border="1">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Quantity (ml)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donations as $donation): ?>
                <tr>
                    <td><?php echo htmlspecialchars($donation['donation_date']); ?></td>
                    <td><?php echo htmlspecialchars($donation['blood_quantity']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="donor_dashboard.php" class="back-link">Back to Dashboard</a></p>
    </main>
</body>
</html>