```php
<?php
require_once "../config/database.php";

$message = "";
$tokenData = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $mobile = trim($_POST["mobile"]);
    $age = (int) $_POST["age"];
    $gender = $_POST["gender"];
    $disease = trim($_POST["disease"]);

    $sql = "INSERT INTO patients
            (full_name, mobile, age, gender, disease)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute([
        $full_name,
        $mobile,
        $age,
        $gender,
        $disease
    ])) {

        $patient_id = $conn->lastInsertId();

        $token_number = "T" . str_pad($patient_id, 4, "0", STR_PAD_LEFT);

        $message = "Patient Registered Successfully!";

        $tokenData = [
            "token" => $token_number,
            "name" => $full_name,
            "mobile" => $mobile,
            "age" => $age,
            "gender" => $gender,
            "disease" => $disease
        ];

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

    <style>
        .token-card {
            background: white;
            color: #222;
            border: 2px dashed #2563eb;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
            text-align: center;
        }

        .token-number {
            font-size: 35px;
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

        <h2>Patient Registration</h2>

        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <?php if ($tokenData): ?>

            <div class="token-card">

                <h2>Hospital Queue Token</h2>

                <div class="token-number">
                    <?php echo htmlspecialchars($tokenData["token"]); ?>
                </div>

                <p>
                    <strong>Patient Name:</strong>
                    <?php echo htmlspecialchars($tokenData["name"]); ?>
                </p>

                <p>
                    <strong>Mobile:</strong>
                    <?php echo htmlspecialchars($tokenData["mobile"]); ?>
                </p>

                <p>
                    <strong>Age:</strong>
                    <?php echo htmlspecialchars((string)$tokenData["age"]); ?>
                </p>

                <p>
                    <strong>Gender:</strong>
                    <?php echo htmlspecialchars($tokenData["gender"]); ?>
                </p>

                <p>
                    <strong>Disease:</strong>
                    <?php echo htmlspecialchars($tokenData["disease"]); ?>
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
                    ctx.fillText("SMART QUEUE", 350, 85);

                    ctx.fillStyle = "#222222";
                    ctx.font = "bold 28px Arial";
                    ctx.fillText("Hospital Queue Token", 350, 140);

                    ctx.fillStyle = "#2563eb";
                    ctx.font = "bold 65px Arial";
                    ctx.fillText(tokenData.token, 350, 230);

                    ctx.textAlign = "left";
                    ctx.fillStyle = "#222222";
                    ctx.font = "22px Arial";

                    ctx.fillText("Patient Name: " + tokenData.name, 65, 300);
                    ctx.fillText("Mobile: " + tokenData.mobile, 65, 340);
                    ctx.fillText("Age: " + tokenData.age, 65, 380);
                    ctx.fillText("Gender: " + tokenData.gender, 350, 380);

                    ctx.font = "18px Arial";
                    ctx.fillText(
                        "Please keep this token for your hospital visit.",
                        65,
                        440
                    );

                    const link = document.createElement("a");

                    link.download = tokenData.token + "-Hospital-Token.png";
                    link.href = canvas.toDataURL("image/png");

                    link.click();
                }
            </script>

        <?php endif; ?>

        <?php if (!$tokenData): ?>

            <form method="POST">

                <label>Full Name</label>
                <input type="text" name="full_name"
                       placeholder="Enter patient name" required>

                <label>Mobile Number</label>
                <input type="tel" name="mobile"
                       placeholder="Enter mobile number" required>

                <label>Age</label>
                <input type="number" name="age"
                       placeholder="Enter age"
                       min="1" max="120" required>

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

        <?php endif; ?>

    </div>

</body>
</html>
```