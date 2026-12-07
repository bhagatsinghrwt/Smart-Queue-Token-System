<?php
require_once "../config/database.php";

$message = "";
$tokenData = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST["patient_id"] ?? "";
    $doctor_id = $_POST["doctor_id"] ?? "";
    $appointment_date = $_POST["appointment_date"] ?? "";

    if (
        !ctype_digit($patient_id) ||
        !ctype_digit($doctor_id)
    ) {
        $message = "Please select a valid patient and doctor!";
    }

    elseif (!$appointment_date || $appointment_date < date("Y-m-d")) {
        $message = "Please select a valid appointment date!";
    }

    else {

        // Check Patient
        $stmt = $conn->prepare(
            "SELECT patient_id, full_name, mobile
             FROM patients WHERE patient_id = ?"
        );

        $stmt->execute([$patient_id]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check Doctor
        $stmt = $conn->prepare(
            "SELECT doctor_id, doctor_name, department
             FROM doctors
             WHERE doctor_id = ? AND available = 1"
        );

        $stmt->execute([$doctor_id]);
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$patient) {

            $message = "Patient not found!";

        } elseif (!$doctor) {

            $message = "Selected doctor is not available!";

        } else {

            // Generate Appointment Token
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

            if ($stmt->execute([
                $patient_id,
                $doctor_id,
                $token,
                $appointment_date,
                $appointment_time
            ])) {

                $message = "Appointment Booked Successfully!";

                $tokenData = [
                    "token" => "T" . str_pad($token, 4, "0", STR_PAD_LEFT),
                    "name" => $patient["full_name"],
                    "mobile" => $patient["mobile"],
                    "doctor" => $doctor["doctor_name"],
                    "department" => $doctor["department"],
                    "date" => $appointment_date
                ];

            } else {

                $message = "Appointment Booking Failed!";
            }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Appointment</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .token-card {
            background: white;
            color: #222;
            border: 2px dashed #2563eb;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }

        .token-number {
            font-size: 45px;
            font-weight: bold;
            color: #2563eb;
            margin: 15px;
        }

        .download-btn {
            background: #16a34a;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>

</head>

<body class="registration-page">

<div class="registration-container">

    <h1>Smart Queue</h1>

    <h2>Book Appointment</h2>

    <p class="success-message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <?php if ($tokenData): ?>

        <div class="token-card">

            <h2>Hospital Queue Token</h2>

            <div class="token-number">
                <?php echo htmlspecialchars($tokenData["token"]); ?>
            </div>

            <p><strong>Patient:</strong>
                <?php echo htmlspecialchars($tokenData["name"]); ?>
            </p>

            <p><strong>Mobile:</strong>
                <?php echo htmlspecialchars($tokenData["mobile"]); ?>
            </p>

            <p><strong>Doctor:</strong>
                <?php echo htmlspecialchars($tokenData["doctor"]); ?>
            </p>

            <p><strong>Department:</strong>
                <?php echo htmlspecialchars($tokenData["department"]); ?>
            </p>

            <p><strong>Appointment Date:</strong>
                <?php echo htmlspecialchars($tokenData["date"]); ?>
            </p>

            <button class="download-btn" onclick="downloadToken()">
                Download Token
            </button>

        </div>

        <script>
            const tokenData = <?php
                echo json_encode(
                    $tokenData,
                    JSON_HEX_TAG |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT |
                    JSON_HEX_AMP
                );
            ?>;

            function downloadToken() {

                const canvas = document.createElement("canvas");

                canvas.width = 700;
                canvas.height = 500;

                const ctx = canvas.getContext("2d");

                ctx.fillStyle = "#ffffff";
                ctx.fillRect(0, 0, 700, 500);

                ctx.strokeStyle = "#2563eb";
                ctx.lineWidth = 6;
                ctx.strokeRect(20, 20, 660, 460);

                ctx.textAlign = "center";

                ctx.fillStyle = "#2563eb";
                ctx.font = "bold 38px Arial";
                ctx.fillText("SMART QUEUE", 350, 80);

                ctx.fillStyle = "#222222";
                ctx.font = "bold 26px Arial";
                ctx.fillText("Hospital Appointment Token", 350, 130);

                ctx.fillStyle = "#2563eb";
                ctx.font = "bold 65px Arial";
                ctx.fillText(tokenData.token, 350, 215);

                ctx.textAlign = "left";
                ctx.fillStyle = "#222222";
                ctx.font = "21px Arial";

                ctx.fillText("Patient: " + tokenData.name, 60, 285);
                ctx.fillText("Mobile: " + tokenData.mobile, 60, 325);
                ctx.fillText("Doctor: " + tokenData.doctor, 60, 365);
                ctx.fillText("Department: " + tokenData.department, 60, 405);
                ctx.fillText("Date: " + tokenData.date, 60, 445);

                const link = document.createElement("a");

                link.download = tokenData.token + "-Queue-Token.png";
                link.href = canvas.toDataURL("image/png");

                link.click();
            }
        </script>

    <?php endif; ?>

    <?php if (!$tokenData): ?>

    <form method="POST">

        <label>Select Patient</label>

        <select name="patient_id" required>
            <option value="">Select Patient</option>

            <?php foreach ($patients as $patient): ?>
                <option value="<?php echo $patient["patient_id"]; ?>">
                    <?php echo htmlspecialchars($patient["full_name"]); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Select Doctor</label>

        <select name="doctor_id" required>
            <option value="">Select Doctor</option>

            <?php foreach ($doctors as $doctor): ?>
                <option value="<?php echo $doctor["doctor_id"]; ?>">
                    <?php
                    echo htmlspecialchars(
                        $doctor["doctor_name"] . " - " . $doctor["department"]
                    );
                    ?>
                </option>
            <?php endforeach; ?>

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

    <?php endif; ?>

    <br>

    <a href="../admin/dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>