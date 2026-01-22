<?php
$host = 'localhost';
$port = '3308'; // Adjust if you're using a custom port
$dbname = 'blood_donation';
$username = 'root';
$password = '';

try {
    // Include the port in the DSN
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // No success message here
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>