<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $mobile = trim($_POST["mobile"]);
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $disease = trim($_POST["disease"]);

    $sql = "INSERT INTO patients
            (full_name, mobile, age, gender, disease)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute([$full_name, $mobile, $age, $gender, $disease])) {
        $message = "Patient Registered Successfully!";
    } else {
        $message = "Registration Failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="registration-page">

    <div class="registration-container">

        <h1>Smart Queue</h1>

        <h2>Patient Registration</h2>

        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="full_name"
                   placeholder="Enter patient name" required>

            <label>Mobile Number</label>
            <input type="tel" name="mobile"
                   placeholder="Enter mobile number" required>

            <label>Age</label>
            <input type="number" name="age"
                   placeholder="Enter age" min="1" max="120" required>

            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label>Disease</label>
            <input type="text" name="disease"
                   placeholder="Enter disease" required>

            <button type="submit">Register Patient</button>

        </form>

        <a href="patient_list.php">View Registered Patients</a>

        <br>

        <a href="../admin/dashboard.php">Back to Dashboard</a>

    </div>

</body>
</html>