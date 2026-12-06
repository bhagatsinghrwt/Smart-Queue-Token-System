<?php
require_once "../config/database.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid Doctor ID!");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM doctors WHERE doctor_id = ?"
);

$stmt->execute([$id]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    die("Doctor Not Found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $doctor_name = trim($_POST["doctor_name"]);
    $department = trim($_POST["department"]);
    $specialization = trim($_POST["specialization"]);

    $sql = "UPDATE doctors
            SET doctor_name = ?,
                department = ?,
                specialization = ?
            WHERE doctor_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $doctor_name,
        $department,
        $specialization,
        $id
    ]);

    header("Location: doctor_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="registration-page">

<div class="registration-container">

    <h1>Smart Queue</h1>
    <h2>Edit Doctor Details</h2>

    <form method="POST">

        <label>Doctor Name</label>

        <input type="text"
               name="doctor_name"
               value="<?php echo htmlspecialchars($doctor['doctor_name']); ?>"
               required>

        <label>Department</label>

        <select name="department" required>

            <?php
            $departments = [
                "General Medicine",
                "Cardiology",
                "Orthopedics",
                "Neurology",
                "Dermatology",
                "Pediatrics",
                "ENT"
            ];

            foreach ($departments as $department) {
                $selected = ($doctor['department'] == $department)
                    ? "selected"
                    : "";

                echo "<option value='" . htmlspecialchars($department) . "' $selected>"
                    . htmlspecialchars($department) .
                    "</option>";
            }
            ?>

        </select>

        <label>Specialization</label>

        <input type="text"
               name="specialization"
               value="<?php echo htmlspecialchars($doctor['specialization']); ?>"
               required>

        <button type="submit">Update Doctor</button>

    </form>

    <a href="doctor_list.php">Back to Doctor List</a>

</div>

</body>
</html>