<?php
include('config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    if ($role == 'patient') {
        $patient_name = $_POST['patient_name'];
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];

        // Insert into patients table
        $sql_patient = "INSERT INTO patients (username, password, patient_name, dob, gender, contact, address)
                        VALUES ('$username', '$password', '$patient_name', '$dob', '$gender', '$contact', '$address')";
        if ($conn->query($sql_patient) === TRUE) {
            echo "Patient registered successfully!";
        } else {
            echo "Error: " . $sql_patient . "<br>" . $conn->error;
        }
    } elseif ($role == 'doctor') {
        $doctor_name = $_POST['doctor_name'];
        $specialization = $_POST['specialization'];
        $hospital = $_POST['hospital'];

        // Insert into doctors table
        $sql_doctor = "INSERT INTO doctors (username, password, doctor_name, specialization, hospital)
                       VALUES ('$username', '$password', '$doctor_name', '$specialization', '$hospital')";
        if ($conn->query($sql_doctor) === TRUE) {
            echo "Doctor registered successfully!";
        } else {
            echo "Error: " . $sql_doctor . "<br>" . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
    <h1>Register</h1>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required><br>
        <label>Password:</label>
        <input type="password" name="password" required><br>
        <label>Role:</label>
        <select name="role" onchange="toggleFields(this.value)" required>
            <option value="">Select Role</option>
            <option value="doctor">Doctor</option>
            <option value="patient">Patient</option>
        </select><br>

        <!-- Patient Fields -->
        <div id="patient-fields" style="display: none;">
            <label>Patient Name:</label>
            <input type="text" name="patient_name"><br>
            <label>Date of Birth:</label>
            <input type="date" name="dob"><br>
            <label>Gender:</label>
            <select name="gender">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select><br>
            <label>Contact:</label>
            <input type="text" name="contact"><br>
            <label>Address:</label>
            <textarea name="address"></textarea><br>
        </div>

        <!-- Doctor Fields -->
        <div id="doctor-fields" style="display: none;">
            <label>Doctor Name:</label>
            <input type="text" name="doctor_name"><br>
            <label>Specialization:</label>
            <input type="text" name="specialization"><br>
            <label>Hospital:</label>
            <input type="text" name="hospital"><br>
        </div>

        <button type="submit">Register</button>
        <script>
            function toggleFields(role) {
                document.getElementById('patient-fields').style.display = role === 'patient' ? 'block' : 'none';
                document.getElementById('doctor-fields').style.display = role === 'doctor' ? 'block' : 'none';
            }
        </script>
    </form>
</body>
</html>