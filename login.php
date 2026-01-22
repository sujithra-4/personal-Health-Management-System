<?php
include('config/database.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check in patients table
    $sql_patient = "SELECT * FROM patients WHERE username = '$username'";
    $result_patient = $conn->query($sql_patient);

    // Check in doctors table
    $sql_doctor = "SELECT * FROM doctors WHERE username = '$username'";
    $result_doctor = $conn->query($sql_doctor);

    if ($result_patient->num_rows > 0) {
        $patient = $result_patient->fetch_assoc();
        if (password_verify($password, $patient['password'])) {
            $_SESSION['user'] = $patient;
            $_SESSION['role'] = 'patient';
            header('Location: patient/dashboard.php');
        } else {
            echo "Invalid password!";
        }
    } elseif ($result_doctor->num_rows > 0) {
        $doctor = $result_doctor->fetch_assoc();
        if (password_verify($password, $doctor['password'])) {
            $_SESSION['user'] = $doctor;
            $_SESSION['role'] = 'doctor';
            header('Location: doctor/dashboard.php');
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <h1>Login</h1>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>