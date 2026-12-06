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

// Dashboard Statistics
$totalDoctors = $conn->query(
    "SELECT COUNT(*) FROM doctors"
)->fetchColumn();

$availableDoctors = $conn->query(
    "SELECT COUNT(*) FROM doctors WHERE available = 1"
)->fetchColumn();

$unavailableDoctors = $conn->query(
    "SELECT COUNT(*) FROM doctors WHERE available = 0"
)->fetchColumn();

// Search and Filters
$search = trim($_GET['search'] ?? "");
$department = $_GET['department'] ?? "";
$availability = $_GET['availability'] ?? "";

// Get Departments
$departmentStmt = $conn->query(
    "SELECT DISTINCT department FROM doctors ORDER BY department"
);

$departments = $departmentStmt->fetchAll(PDO::FETCH_COLUMN);

// Doctor Query
$sql = "SELECT * FROM doctors WHERE 1=1";
$params = [];

// Search Doctor
if ($search !== "") {
    $sql .= " AND (doctor_name LIKE ? OR specialization LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Department Filter
if ($department !== "" && in_array($department, $departments, true)) {
    $sql .= " AND department = ?";
    $params[] = $department;
}

// Availability Filter
if ($availability === "1" || $availability === "0") {
    $sql .= " AND available = ?";
    $params[] = (int)$availability;
}

$sql .= " ORDER BY doctor_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Doctor Management</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        .doctor-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .doctor-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .doctor-card h3 {
            color: #555;
            margin: 0 0 10px;
        }

        .doctor-card p {
            font-size: 28px;
            font-weight: bold;
            color: #1565c0;
            margin: 0;
        }

        .doctor-filter {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .doctor-filter input,
        .doctor-filter select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .doctor-filter button {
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

        <h2>Doctor Management</h2>

        <a href="add_doctor.php" class="add-patient-btn">
            + Add New Doctor
        </a>

    </div>

    <!-- Doctor Statistics -->

    <div class="doctor-stats">

        <div class="doctor-card">
            <h3>Total Doctors</h3>
            <p><?php echo $totalDoctors; ?></p>
        </div>

        <div class="doctor-card">
            <h3>Available Doctors</h3>
            <p><?php echo $availableDoctors; ?></p>
        </div>

        <div class="doctor-card">
            <h3>Unavailable Doctors</h3>
            <p><?php echo $unavailableDoctors; ?></p>
        </div>

    </div>

    <!-- Search and Filters -->

    <form method="GET" class="doctor-filter">

        <input
            type="text"
            name="search"
            placeholder="Search Doctor..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="department">

            <option value="">All Departments</option>

            <?php foreach ($departments as $d) { ?>

                <option value="<?php echo htmlspecialchars($d); ?>"
                    <?php if ($department === $d) echo "selected"; ?>>

                    <?php echo htmlspecialchars($d); ?>

                </option>

            <?php } ?>

        </select>

        <select name="availability">

            <option value="">All Availability</option>

            <option value="1" <?php if ($availability === "1") echo "selected"; ?>>
                Available
            </option>

            <option value="0" <?php if ($availability === "0") echo "selected"; ?>>
                Not Available
            </option>

        </select>

        <button type="submit">Search / Filter</button>

        <a href="doctor_list.php" class="reset-btn">Reset</a>

    </form>

    <!-- Doctor Table -->

    <div class="patient-table-container">

        <table>

            <tr>
                <th>Doctor ID</th>
                <th>Doctor Name</th>
                <th>Department</th>
                <th>Specialization</th>
                <th>Availability</th>
                <th>Action</th>
            </tr>

            <?php if (count($doctors) > 0) { ?>

                <?php foreach ($doctors as $doctor) { ?>

                <tr>

                    <td><?php echo $doctor['doctor_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($doctor['doctor_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($doctor['department']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($doctor['specialization']); ?>
                    </td>

                    <td>
                        <?php echo $doctor['available'] == 1
                            ? "Available"
                            : "Not Available"; ?>
                    </td>

                    <td>

                        <a
                            href="edit_doctor.php?id=<?php echo $doctor['doctor_id']; ?>"
                            class="edit-btn">
                            Edit
                        </a>

                        <form method="POST"
                              action="delete_doctor.php"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this doctor?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $doctor['doctor_id']; ?>">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>

                        <form method="POST"
                              action="toggle_doctor.php"
                              style="display:inline;">

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $doctor['doctor_id']; ?>">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                            <button type="submit">

                                <?php echo $doctor['available'] == 1
                                    ? "Make Unavailable"
                                    : "Make Available"; ?>

                            </button>

                        </form>

                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No Doctors Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <p>Total Doctors Found: <?php echo count($doctors); ?></p>

</div>

</body>
</html>