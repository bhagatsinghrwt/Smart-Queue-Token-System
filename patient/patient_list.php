<?php
session_start();

require_once "../config/database.php";

// Admin Login Check
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin/login.php");
    exit;
}

// CSRF Token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Search
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Pagination Settings
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Total Patients
$countSql = "SELECT COUNT(*) FROM patients
             WHERE full_name LIKE ?
             OR mobile LIKE ?";

$countStmt = $conn->prepare($countSql);

$searchTerm = "%" . $search . "%";

$countStmt->execute([$searchTerm, $searchTerm]);

$totalPatients = $countStmt->fetchColumn();

$totalPages = ceil($totalPatients / $limit);

// Current Page Patients
$sql = "SELECT * FROM patients
        WHERE full_name LIKE ?
        OR mobile LIKE ?
        ORDER BY patient_id DESC
        LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);

$stmt->execute([$searchTerm, $searchTerm]);

$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Patients</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .pagination {
            margin-top: 25px;
            text-align: center;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 10px 15px;
            margin: 4px;
            background: #e3f2fd;
            color: #1565c0;
            text-decoration: none;
            border-radius: 5px;
        }

        .pagination .active {
            background: #1565c0;
            color: white;
        }

        .pagination a:hover {
            background: #1565c0;
            color: white;
        }
    </style>

</head>

<body>

<div class="sidebar">

    <h2>Smart Queue</h2>

    <a href="../admin/dashboard.php">Dashboard</a>
    <a href="patient_list.php">Patients</a>
    <a href="doctor_list.php">Doctors</a>
    <a href="my_appointments.php">Appointments</a>
    <a href="queue_display.php">Queue Display</a>
    <a href="../admin/logout.php">Logout</a>

</div>

<div class="main-content">

    <h1>Smart Queue Token System</h1>

    <div class="patient-header">

        <h2>Registered Patients</h2>

        <a href="register.php" class="add-patient-btn">
            + Add New Patient
        </a>

    </div>

    <!-- Search -->

    <div class="patient-search">

        <form method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search by patient name or mobile..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>

            <a href="patient_list.php">Reset</a>

        </form>

    </div>

    <!-- Patient Table -->

    <div class="patient-table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Mobile</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Disease</th>
                <th>Action</th>
            </tr>

            <?php if (count($patients) > 0) { ?>

                <?php foreach ($patients as $patient) { ?>

                <tr>

                    <td><?php echo $patient['patient_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($patient['full_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($patient['mobile']); ?>
                    </td>

                    <td><?php echo $patient['age']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($patient['gender']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($patient['disease']); ?>
                    </td>

                    <td>

                        <a
                            href="edit_patient.php?id=<?php echo $patient['patient_id']; ?>"
                            class="edit-btn">
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="delete_patient.php"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this patient?');">

                            <input
                                type="hidden"
                                name="patient_id"
                                value="<?php echo $patient['patient_id']; ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                            >

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">No Patients Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <!-- Pagination -->

    <?php if ($totalPages > 1) { ?>

        <div class="pagination">

            <?php if ($page > 1) { ?>

                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                    Previous
                </a>

            <?php } ?>

            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

                <?php if ($i == $page) { ?>

                    <span class="active">
                        <?php echo $i; ?>
                    </span>

                <?php } else { ?>

                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                        <?php echo $i; ?>
                    </a>

                <?php } ?>

            <?php } ?>

            <?php if ($page < $totalPages) { ?>

                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                    Next
                </a>

            <?php } ?>

        </div>

    <?php } ?>

    <p>
        Total Patients: <?php echo $totalPatients; ?>
    </p>

</div>

</body>
</html>