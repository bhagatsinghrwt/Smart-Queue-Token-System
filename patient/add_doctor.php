<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $doctor_name = trim($_POST["doctor_name"]);
    $department = trim($_POST["department"]);
    $specialization = trim($_POST["specialization"]);

    $sql = "INSERT INTO doctors
            (doctor_name, department, specialization, available)
            VALUES (?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute([
        $doctor_name,
        $department,
        $specialization
    ])) {
        $message = "Doctor Added Successfully!";
    } else {
        $message = "Failed to Add Doctor!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add New Doctor</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="registration-page">

<div class="registration-container">

    <h1>Smart Queue</h1>

    <h2>Add New Doctor</h2>

    <p class="success-message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Doctor Name</label>

        <input
            type="text"
            name="doctor_name"
            placeholder="Enter doctor name"
            required
        >

        <label>Department</label>

        <select name="department" required>

            <option value="">Select Department</option>

            <option value="General Medicine">General Medicine</option>
            <option value="Cardiology">Cardiology</option>
            <option value="Orthopedics">Orthopedics</option>
            <option value="Neurology">Neurology</option>
            <option value="Dermatology">Dermatology</option>
            <option value="Pediatrics">Pediatrics</option>
            <option value="ENT">ENT</option>

        </select>

        <label>Specialization</label>

        <input
            type="text"
            name="specialization"
            placeholder="Enter specialization"
            required
        >

        <button type="submit">Add Doctor</button>

    </form>

    <a href="doctor_list.php">Back to Doctor List</a>

</div>

</body>
</html>