<?php
session_start();

require_once "../config/database.php";

// Admin Login Check
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// CSRF Token
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CSRF Security Check
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Security Check Failed!");
    }

    $full_name = trim($_POST["full_name"]);
    $admin_number = trim($_POST["admin_number"]);
    $plain_password = $_POST["password"];

    if (strlen($plain_password) < 8) {

        $message = "Password must contain at least 8 characters!";
        $message_type = "error";

    } else {

        $password = password_hash($plain_password, PASSWORD_DEFAULT);

        try {

            $stmt = $conn->prepare(
                "INSERT INTO admins (full_name, admin_number, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $full_name,
                $admin_number,
                $password
            ]);

            $message = "New Admin Account Created Successfully!";
            $message_type = "success";

        } catch (PDOException $e) {

            $message = "Admin Number already exists or an error occurred.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add New Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .icon {
            width: 70px;
            height: 70px;
            background: #e3f2fd;
            color: #1565c0;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #1565c0;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #1976d2;
            box-shadow: 0 0 5px rgba(25, 118, 210, 0.2);
        }

        .message {
            padding: 12px;
            border-radius: 7px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .error {
            background: #ffebee;
            color: #c62828;
        }

        .create-btn {
            width: 100%;
            padding: 14px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .create-btn:hover {
            background: #0d47a1;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #1565c0;
            text-decoration: none;
            font-size: 14px;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="icon">👤</div>

        <h2>Add New Admin</h2>

        <p class="subtitle">
            Smart Queue Token Management System
        </p>

        <?php if ($message != "") { ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <div class="form-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    placeholder="Enter Full Name"
                    maxlength="100"
                    required
                >

            </div>

            <div class="form-group">

                <label>Admin Number</label>

                <input
                    type="text"
                    name="admin_number"
                    placeholder="Enter Admin Number"
                    maxlength="50"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    minlength="8"
                    required
                >

            </div>

            <button type="submit" class="create-btn">
                Create Admin Account
            </button>

        </form>

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</body>
</html>