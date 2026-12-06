<?php
require_once "../config/database.php";

$message = "";
$token = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST["patient_id"] ?? "";
    $doctor_id = $_POST["doctor_id"] ?? "";
    $appointment_date = $_POST["appointment_date"] ?? "";

    // Validate Patient and Doctor IDs
    if (
        !ctype_digit($patient_id) ||
        !ctype_digit($doctor_id)
    ) {
        $message = "Please select a valid patient and doctor!";
    }

    // Validate Appointment Date
    elseif ($appointment_date < date("Y-m-d")) {
        $message = "Please select a valid appointment date!";
    }

    else {

        // Check Patient
        $stmt = $conn->prepare(
            "SELECT patient_id FROM patients WHERE patient_id = ?"
        );

        $stmt->execute([$patient_id]);

        $patient = $stmt->fetch();

        // Check Doctor Availability
        $stmt = $conn->prepare(
            "SELECT doctor_id FROM doctors
             WHERE doctor_id = ? AND available = 1"
        );

        $stmt->execute([$doctor_id]);

        $doctor = $stmt->fetch();

        if (!$patient) {

            $message = "Patient not found!";

        } elseif (!$doctor) {

            $message = "Selected doctor is not available!";

        } else {

            // Generate Token Number
            $stmt = $conn->prepare(
                "SELECT COALESCE(MAX(token_number), 0) + 1
                 FROM appointments
                 WHERE appointment_date = ?
                 AND doctor_id = ?"
            );

            $stmt->execute([
                $appointment_date,
                $doctor_id
            ]);

            $token = $stmt->fetchColumn();

            $appointment_time = date("H:i:s");

            // Insert Appointment
            $sql = "INSERT INTO appointments
                    (patient_id, doctor_id, token_number,
                     appointment_date, appointment_time, status)
                    VALUES (?, ?, ?, ?, ?, 'Waiting')";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $patient_id,
                $doctor_id,
                $token,
                $appointment_date,
                $appointment_time
            ]);

            $message = "Appointment Booked Successfully!";
        }
    }
}

// Fetch Patients
$patients = $conn->query(
    "SELECT patient_id, full_name
     FROM patients
     ORDER BY full_name ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// Fetch Available Doctors
$doctors = $conn->query(
    "SELECT doctor_id, doctor_name, department
     FROM doctors
     WHERE available = 1
     ORDER BY doctor_name ASC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Book Appointment</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body class="registration-page">

<div class="registration-container">

    <h1>Smart Queue</h1>

    <h2>Book Appointment</h2>

    <p class="success-message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <?php if ($token !== "") { ?>

        <h3 style="text-align:center; color:green;">
            Your Token Number:
            <?php echo htmlspecialchars((string)$token); ?>
        </h3>

    <?php } ?>

    <form method="POST">

        <label>Select Patient</label>

        <select name="patient_id" required>

            <option value="">Select Patient</option>

            <?php foreach ($patients as $patient) { ?>

                <option value="<?php echo $patient['patient_id']; ?>">

                    <?php echo htmlspecialchars($patient['full_name']); ?>

                </option>

            <?php } ?>

        </select>

        <label>Select Doctor</label>

        <select name="doctor_id" required>

            <option value="">Select Doctor</option>

            <?php foreach ($doctors as $doctor) { ?>

                <option value="<?php echo $doctor['doctor_id']; ?>">

                    <?php
                    echo htmlspecialchars(
                        $doctor['doctor_name'] . " - " . $doctor['department']
                    );
                    ?>

                </option>

            <?php } ?>

        </select>

        <label>Appointment Date</label>

        <input
            type="date"
            name="appointment_date"
            min="<?php echo date('Y-m-d'); ?>"
            required
        >

        <button type="submit">
            Book Appointment
        </button>

    </form>

    <a href="../admin/dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>
</html>