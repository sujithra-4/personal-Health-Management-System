<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/register.css">
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="contact">Contact:</label>
        <input type="text" id="contact" name="contact" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required></textarea><br>

        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="">-- Select Role --</option>
            <option value="donor">Donor</option>
            <option value="admin">Blood Bank Admin</option>
        </select><br>

        <!-- Donor-Specific Fields -->
        <div id="donor-fields" style="display: none;">
            <label for="blood_type">Blood Type:</label>
            <select id="blood_type" name="blood_type" required>
                <option value="">-- Select Blood Type --</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select><br>
        </div>

        <!-- Admin-Specific Fields -->
        <div id="admin-fields" style="display: none;">
            <label for="blood_bank_name">Blood Bank Name:</label>
            <input type="text" id="blood_bank_name" name="blood_bank_name" required><br>
        </div>

        <button type="submit" name="register">Register</button>
    </form>

    <script>
        const roleSelect = document.querySelector('#role');
        const donorFields = document.getElementById('donor-fields');
        const adminFields = document.getElementById('admin-fields');

        roleSelect.addEventListener('change', () => {
            if (roleSelect.value === 'donor') {
                donorFields.style.display = 'block';
                adminFields.style.display = 'none';

                // Make donor-specific fields required
                document.getElementById('blood_type').setAttribute('required', 'true');
                document.getElementById('blood_bank_name').removeAttribute('required');
            } else if (roleSelect.value === 'admin') {
                donorFields.style.display = 'none';
                adminFields.style.display = 'block';

                // Make admin-specific fields required
                document.getElementById('blood_bank_name').setAttribute('required', 'true');
                document.getElementById('blood_type').removeAttribute('required');
            } else {
                donorFields.style.display = 'none';
                adminFields.style.display = 'none';

                // Remove required attributes for both fields
                document.getElementById('blood_type').removeAttribute('required');
                document.getElementById('blood_bank_name').removeAttribute('required');
            }
        });
    </script>

    <?php
    include '../db/db_connection.php';

    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $address = $_POST['address'];
        $role = $_POST['role'];

        try {
            if ($role === 'donor') {
                $blood_type = $_POST['blood_type'];
                $sql = "INSERT INTO Donor (name, contact, email, password, blood_type, address)
                        VALUES (:name, :contact, :email, :password, :blood_type, :address)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':name' => $name,
                    ':contact' => $contact,
                    ':email' => $email,
                    ':password' => $password,
                    ':blood_type' => $blood_type,
                    ':address' => $address
                ]);
                echo "Donor registered successfully!";
            } elseif ($role === 'admin') {
                $blood_bank_name = $_POST['blood_bank_name'];
                $sql = "INSERT INTO BloodBankAdmin (name, contact, email, password, blood_bank_name, address)
                        VALUES (:name, :contact, :email, :password, :blood_bank_name, :address)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':name' => $name,
                    ':contact' => $contact,
                    ':email' => $email,
                    ':password' => $password,
                    ':blood_bank_name' => $blood_bank_name,
                    ':address' => $address
                ]);
                echo "Blood Bank Admin registered successfully!";
            } else {
                echo "Invalid role selected!";
            }
        } catch (Exception $e) {
            echo "An error occurred: " . $e->getMessage();
        }
    }
    ?>
</body>
</html>