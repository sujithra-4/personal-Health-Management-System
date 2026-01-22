<?php
session_start(); // Start the session

// Include the database connection file
include '../db/db_connection.php';

if (isset($_POST['login'])) {
    // Retrieve form inputs
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    try {
        // Determine the correct SQL query based on the role
        if ($role === 'donor') {
            $sql = "SELECT * FROM Donor WHERE email = :email";
        } elseif ($role === 'admin') {
            $sql = "SELECT * FROM BloodBankAdmin WHERE email = :email";
        } else {
            throw new Exception('Invalid role selected.');
        }

        // Prepare and execute the query
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify user exists and password is correct
        if ($user && password_verify($password, $user['password'])) {
            // Set session variables based on role
            if ($role === 'donor') {
                $_SESSION['donor_id'] = $user['donor_id'];
                header("Location: ../donor/donor_dashboard.php");
            } elseif ($role === 'admin') {
                $_SESSION['admin_id'] = $user['admin_id'];
                header("Location: ../bloodbank/bloodbank_dashboard.php");
            }
            exit(); // Prevent further script execution
        } else {
            $error = "Invalid email or password!";
        }
    } catch (Exception $e) {
        $error = "An error occurred: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <h2>Login</h2>
    <form method="POST" action="">
        <label>Email:</label>
        <input type="email" name="email" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <label>Role:</label>
        <select name="role" required>
            <option value="donor">Donor</option>
            <option value="admin">Blood Bank Admin</option>
        </select><br>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    // Display error message if it exists
    if (isset($error)) {
        echo "<p class='error'>$error</p>";
    }
    ?>
</body>
</html>