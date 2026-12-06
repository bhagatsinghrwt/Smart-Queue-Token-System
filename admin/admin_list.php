<?php
session_start();

require_once "../config/database.php";

// Admin Login Check
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";
$message_type = "";

// CSRF Token
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Remove Admin
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Security Check Failed!");
    }

    if (
        !isset($_POST["admin_id"]) ||
        !ctype_digit($_POST["admin_id"])
    ) {
        die("Invalid Admin ID!");
    }

    $delete_id = (int) $_POST["admin_id"];
    $current_admin_id = (int) $_SESSION["admin_id"];

    // Prevent deleting own account
    if ($delete_id === $current_admin_id) {

        $message = "You cannot delete your own account!";
        $message_type = "error";

    } else {

        try {

            $conn->beginTransaction();

            // Lock admin rows during deletion check
            $lock = $conn->query(
                "SELECT admin_id FROM admins FOR UPDATE"
            );

            $all_admins = $lock->fetchAll(PDO::FETCH_COLUMN);

            // Prevent deleting last admin
            if (count($all_admins) <= 1) {

                $conn->rollBack();

                $message = "Last Admin Account cannot be deleted!";
                $message_type = "error";

            } elseif (!in_array($delete_id, array_map('intval', $all_admins), true)) {

                $conn->rollBack();

                $message = "Admin not found!";
                $message_type = "error";

            } else {

                $stmt = $conn->prepare(
                    "DELETE FROM admins WHERE admin_id = ?"
                );

                $stmt->execute([$delete_id]);

                $conn->commit();

                $message = "Admin Account Removed Successfully!";
                $message_type = "success";
            }

        } catch (PDOException $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $message = "Unable to remove Admin Account!";
            $message_type = "error";
        }
    }
}

// Fetch Admins
$stmt = $conn->query(
    "SELECT admin_id, full_name, admin_number, created_at
     FROM admins
     ORDER BY admin_id DESC"
);

$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Admins</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 25px;
        }

        .admin-table th,
        .admin-table td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .admin-table th {
            background: #1565c0;
            color: white;
        }

        .admin-table tr:nth-child(even) {
            background: #f2f7fc;
        }

        .total-box {
            background: white;
            padding: 18px;
            border-radius: 8px;
            margin-top: 20px;
            display: inline-block;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #1565c0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .table-container {
            overflow-x: auto;
        }

        .remove-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .remove-btn:hover {
            background: #b02a37;
        }

        .current-admin {
            color: #198754;
            font-weight: bold;
        }

        .message {
            padding: 12px;
            margin-top: 20px;
            border-radius: 6px;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .error {
            background: #ffebee;
            color: #c62828;
        }
    </style>

</head>

<body>

<div class="sidebar">

    <h2>Smart Queue</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="admin_list.php">Manage Admins</a>
    <a href="create_admin.php">Add New Admin</a>
    <a href="../patient/patient_list.php">Patients</a>
    <a href="../patient/doctor_list.php">Doctors</a>
    <a href="../patient/my_appointments.php">Appointments</a>
    <a href="../patient/queue_display.php">Queue Display</a>
    <a href="logout.php">Logout</a>

</div>

<div class="main-content">

    <h1>Manage Admins</h1>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!
    </h3>

    <?php if ($message != "") { ?>

        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <div class="total-box">
        <h3>Total Admins: <?php echo count($admins); ?></h3>
    </div>

    <div class="table-container">

        <table class="admin-table">

            <tr>
                <th>Admin ID</th>
                <th>Full Name</th>
                <th>Admin Number</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>

            <?php if (count($admins) > 0) { ?>

                <?php foreach ($admins as $admin) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($admin["admin_id"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($admin["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($admin["admin_number"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($admin["created_at"]); ?>
                        </td>

                        <td>

                            <?php if ((int)$admin["admin_id"] === (int)$_SESSION["admin_id"]) { ?>

                                <span class="current-admin">
                                    Current Admin
                                </span>

                            <?php } else { ?>

                                <form method="POST"
                                    onsubmit="return confirm('Are you sure you want to remove this Admin?');">

                                    <input
                                        type="hidden"
                                        name="admin_id"
                                        value="<?php echo htmlspecialchars($admin["admin_id"]); ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                                    >

                                    <button type="submit" class="remove-btn">
                                        Remove
                                    </button>

                                </form>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No Admin Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="dashboard.php" class="back-link">
        Back to Dashboard
    </a>

</div>

</body>
</html>