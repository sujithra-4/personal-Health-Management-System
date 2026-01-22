<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../db/db_connection.php';
$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $blood_type = trim($_POST['blood_type']);
    $quantity = (int) trim($_POST['quantity']);

    // Validate inputs
    if (empty($blood_type) || $quantity <= 0) {
        echo "Invalid input. Please provide valid blood type and quantity.";
    } else {
        try {
            // Insert or update blood inventory
            $sql = "INSERT INTO BloodInventory (admin_id, blood_type, quantity) 
                    VALUES (:admin_id, :blood_type, :quantity)
                    ON DUPLICATE KEY UPDATE quantity = quantity + :quantity";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':admin_id' => $admin_id, ':blood_type' => $blood_type, ':quantity' => $quantity]);

            echo "Inventory updated successfully!";
        } catch (Exception $e) {
            echo "An error occurred while updating inventory: " . $e->getMessage();
        }
    }
}

// Fetch current inventory
try {
    $sql = "SELECT blood_type, quantity FROM BloodInventory WHERE admin_id = :admin_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':admin_id' => $admin_id]);
    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "An error occurred while fetching inventory: " . $e->getMessage();
    $inventory = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blood Inventory</title>
    <link rel="stylesheet" href="../assets/css/manage_inventory.css">
</head>
<body>
    <header>
        <h1>Manage Blood Inventory</h1>
    </header>
    <main>
        <div class="content">
            <section class="form-section">
                <form method="POST" action="">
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

                    <button type="submit" name="update">Update Inventory</button>
                </form>
            </section>
            <section class="inventory-section">
                <h3>Current Inventory</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Blood Type</th>
                            <th>Quantity (ml)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($inventory)): ?>
                            <?php foreach ($inventory as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['blood_type']); ?></td>
                                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2">No inventory available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>
        <footer>
            <p><a href="bloodbank_dashboard.php" class="back-link">Back to Dashboard</a></p>
        </footer>
    </main>
</body>
</html>