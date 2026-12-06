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

// Search Filters
$search = trim($_GET['search'] ?? "");
$status = $_GET['status'] ?? "";
$date = $_GET['date'] ?? "";

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Base Query
$baseSql = " FROM appointments
             JOIN patients
                ON appointments.patient_id = patients.patient_id
             JOIN doctors
                ON appointments.doctor_id = doctors.doctor_id
             WHERE patients.full_name LIKE ?";

$params = ["%" . $search . "%"];

// Status Filter
$allowedStatuses = ['Waiting', 'Called', 'Completed', 'Cancelled'];

if (in_array($status, $allowedStatuses, true)) {
    $baseSql .= " AND appointments.status = ?";
    $params[] = $status;
}

// Date Filter
if ($date !== "") {
    $baseSql .= " AND appointments.appointment_date = ?";
    $params[] = $date;
}

// Total Appointments
$countStmt = $conn->prepare("SELECT COUNT(*)" . $baseSql);
$countStmt->execute($params);

$totalAppointments = $countStmt->fetchColumn();

$totalPages = (int) ceil($totalAppointments / $limit);

// Correct Page
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

// Appointment Data
$sql = "SELECT
            appointments.*,
            patients.full_name,
            doctors.doctor_name,
            doctors.department"
        . $baseSql .
        " ORDER BY appointments.appointment_id DESC
          LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Appointment Management</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        .filter-box {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-box input,
        .filter-box select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .filter-box button {
            padding: 10px 18px;
            background: #1565c0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .reset-btn {
            padding: 10px 18px;
            background: #777;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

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

        <h2>Appointment Management</h2>

        <a href="book_appointment.php" class="add-patient-btn">
            + Book Appointment
        </a>

    </div>

    <!-- Search and Filters -->

    <form method="GET" class="filter-box">

        <input
            type="text"
            name="search"
            placeholder="Search Patient Name"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="status">

            <option value="">All Status</option>

            <?php foreach ($allowedStatuses as $s) { ?>

                <option value="<?php echo $s; ?>"
                    <?php if ($status == $s) echo "selected"; ?>>
                    <?php echo $s; ?>
                </option>

            <?php } ?>

        </select>

        <input
            type="date"
            name="date"
            value="<?php echo htmlspecialchars($date); ?>"
        >

        <button type="submit">Search / Filter</button>

        <a href="my_appointments.php" class="reset-btn">
            Reset
        </a>

    </form>

    <!-- Appointment Table -->

    <div class="patient-table-container">

        <table>

            <tr>
                <th>Appointment ID</th>
                <th>Patient Name</th>
                <th>Doctor</th>
                <th>Department</th>
                <th>Token</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if (count($appointments) > 0) { ?>

                <?php foreach ($appointments as $appointment) { ?>

                <tr>

                    <td><?php echo $appointment['appointment_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($appointment['full_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($appointment['doctor_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($appointment['department']); ?>
                    </td>

                    <td><?php echo $appointment['token_number']; ?></td>

                    <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>

                    <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>

                    <td>
                        <?php echo htmlspecialchars($appointment['status']); ?>
                    </td>

                    <td>

                        <?php if ($appointment['status'] == 'Waiting') { ?>

                            <form method="POST" action="call_patient.php" style="display:inline;">

                                <input type="hidden" name="appointment_id"
                                    value="<?php echo $appointment['appointment_id']; ?>">

                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                <button type="submit">Call Patient</button>

                            </form>

                            <form method="POST"
                                action="cancel_appointment.php"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to cancel this appointment?');">

                                <input type="hidden" name="appointment_id"
                                    value="<?php echo $appointment['appointment_id']; ?>">

                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                <button type="submit" class="delete-btn">
                                    Cancel
                                </button>

                            </form>

                        <?php } elseif ($appointment['status'] == 'Called') { ?>

                            <form method="POST" action="complete_appointment.php" style="display:inline;">

                                <input type="hidden" name="appointment_id"
                                    value="<?php echo $appointment['appointment_id']; ?>">

                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                <button type="submit">
                                    Complete Appointment
                                </button>

                            </form>

                        <?php } elseif ($appointment['status'] == 'Completed') { ?>

                            Completed

                        <?php } elseif ($appointment['status'] == 'Cancelled') { ?>

                            Cancelled

                        <?php } ?>

                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="9">No Appointments Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <!-- Pagination -->

    <?php if ($totalPages > 1) { ?>

        <div class="pagination">

            <?php if ($page > 1) { ?>

                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&date=<?php echo urlencode($date); ?>">
                    Previous
                </a>

            <?php } ?>

            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

                <?php if ($i == $page) { ?>

                    <span class="active"><?php echo $i; ?></span>

                <?php } else { ?>

                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&date=<?php echo urlencode($date); ?>">
                        <?php echo $i; ?>
                    </a>

                <?php } ?>

            <?php } ?>

            <?php if ($page < $totalPages) { ?>

                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&date=<?php echo urlencode($date); ?>">
                    Next
                </a>

            <?php } ?>

        </div>

    <?php } ?>

    <p>
        Total Appointments: <?php echo $totalAppointments; ?>
    </p>

</div>

</body>
</html>