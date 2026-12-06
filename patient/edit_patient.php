<?php
require_once "../config/database.php";

if (!isset($_GET['id'])) {
    die("Patient ID Missing!");
}

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM patients WHERE patient_id = ?"
);

$stmt->execute([$id]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient Not Found!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $mobile = trim($_POST["mobile"]);
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $disease = trim($_POST["disease"]);

    $sql = "UPDATE patients
            SET full_name = ?,
                mobile = ?,
                age = ?,
                gender = ?,
                disease = ?
            WHERE patient_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $full_name,
        $mobile,
        $age,
        $gender,
        $disease,
        $id
    ]);

    header("Location: patient_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="registration-page">

<div class="registration-container">

    <h1>Smart Queue</h1>

    <h2>Edit Patient Details</h2>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($patient['full_name']); ?>"
        required>

        <label>Mobile Number</label>
        <input type="tel" name="mobile"
        value="<?php echo htmlspecialchars($patient['mobile']); ?>"
        required>

        <label>Age</label>
        <input type="number" name="age"
        value="<?php echo htmlspecialchars($patient['age']); ?>"
        required>

        <label>Gender</label>

        <select name="gender" required>
            <option value="Male" <?php if($patient['gender']=="Male") echo "selected"; ?>>Male</option>

            <option value="Female" <?php if($patient['gender']=="Female") echo "selected"; ?>>Female</option>

            <option value="Other" <?php if($patient['gender']=="Other") echo "selected"; ?>>Other</option>
        </select>

        <label>Disease</label>
        <input type="text" name="disease"
        value="<?php echo htmlspecialchars($patient['disease']); ?>"
        required>

        <button type="submit">Update Patient</button>

    </form>

    <a href="patient_list.php">Back to Patient List</a>

</div>

</body>
</html>