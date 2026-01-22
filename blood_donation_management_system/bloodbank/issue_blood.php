<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../db/db_connection.php';
$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['issue'])) {
    $hospital_name = trim($_POST['hospital_name']);
    $blood_type = trim($_POST['blood_type']);
    $quantity = (int) trim($_POST['quantity']);

    // Validate inputs
    if (empty($hospital_name) || empty($blood_type) || $quantity <= 0) {
        echo "All fields are required, and quantity must be greater than zero.";
    } else {
        try {
            // Start transaction to ensure data integrity
            $conn->beginTransaction();

            // Check if enough blood is available in inventory
            $sql = "SELECT quantity FROM BloodInventory WHERE admin_id = :admin_id AND blood_type = :blood_type";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id, ':blood_type' => $blood_type]);
            $inventory = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($inventory && $inventory['quantity'] >= $quantity) {
                // Deduct the issued blood from inventory
                $update_sql = "UPDATE BloodInventory 
                               SET quantity = quantity - :quantity 
                               WHERE admin_id = :admin_id AND blood_type = :blood_type";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->execute([':quantity' => $quantity, ':admin_id' => $admin_id, ':blood_type' => $blood_type]);

                // Log the transaction (optional, for audit purposes)
                $log_sql = "INSERT INTO IssuedBloodLog (admin_id, hospital_name, blood_type, quantity, issue_date) 
                            VALUES (:admin_id, :hospital_name, :blood_type, :quantity, NOW())";
                $log_stmt = $conn->prepare($log_sql);
                $log_stmt->execute([
                    ':admin_id' => $admin_id,
                    ':hospital_name' => $hospital_name,
                    ':blood_type' => $blood_type,
                    ':quantity' => $quantity
                ]);

                // Commit transaction
                $conn->commit();

                echo "Blood issued successfully to $hospital_name.";
            } else {
                echo "Insufficient blood stock for type $blood_type.";
            }
        } catch (Exception $e) {
            // Rollback transaction in case of an error
            $conn->rollBack();
            echo "An error occurred: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Blood</title>
    <link rel="stylesheet" href="../assets/css/issue_blood.css">
</head>
<body>
    <header>
        <h1>Issue Blood to Hospital</h1>
    </header>
    <main>
        <form method="POST" action="">
            <label for="hospital_name">Hospital Name:</label>
            <input type="text" id="hospital_name" name="hospital_name" required>

            <label for="blood_type">Blood Type:</label>
            <select id="blood_type" name="blood_type" required>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>

            <label for="quantity">Quantity (ml):</label>
            <input type="number" id="quantity" name="quantity" min="1" required>

            <button type="submit" name="issue">Issue Blood</button>
        </form>
        <p><a href="bloodbank_dashboard.php" class="back-link">Back to Dashboard</a></p>
    </main>
</body>
</html>