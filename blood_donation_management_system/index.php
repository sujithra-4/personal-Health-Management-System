<?php
session_start();

// Check if the user is already logged in
if (isset($_SESSION['donor_id'])) {
    header("Location: donor/donor_dashboard.php");
    exit();
} elseif (isset($_SESSION['admin_id'])) {
    header("Location: bloodbank/bloodbank_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Donation Management System</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <header>
        <nav>
            <div class="container">
                <h1>Blood Donation</h1>
                <div class="nav-links">
                    <a href="auth/login.php" class="button">Login</a>
                    <a href="auth/register.php" class="button">Register</a>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <h1>Welcome to the Blood Donation Management System</h1>
        
    </main>
</body>
</html>