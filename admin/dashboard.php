<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Dashboard Statistics
$total_patients = $conn->query(
    "SELECT COUNT(*) FROM patients"
)->fetchColumn();

$total_doctors = $conn->query(
    "SELECT COUNT(*) FROM doctors"
)->fetchColumn();

$total_appointments = $conn->query(
    "SELECT COUNT(*) FROM appointments"
)->fetchColumn();

$waiting_patients = $conn->query(
    "SELECT COUNT(*) FROM appointments WHERE status = 'Waiting'"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h2>Smart Queue</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="../patient/patient_list.php">Patients</a>

    <a href="../patient/doctor_list.php">Doctors</a>

    <a href="../patient/my_appointments.php">Appointments</a>

    <a href="../patient/queue_display.php">Queue Display</a>

    <a href="create_admin.php">Add New Admin</a>

    <a href="admin_list.php">Manage Admins</a>

    <a href="logout.php">Logout</a>

</div>

<!-- Main Content -->

<div class="main-content">

    <h1>Smart Queue Token System</h1>

    <h2>Admin Dashboard</h2>

    <h3>
        Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!
    </h3>

    <hr>

    <!-- Dashboard Cards -->

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Patients</h3>
            <p><?php echo $total_patients; ?></p>
        </div>

        <div class="card">
            <h3>Total Doctors</h3>
            <p><?php echo $total_doctors; ?></p>
        </div>

        <div class="card">
            <h3>Total Appointments</h3>
            <p><?php echo $total_appointments; ?></p>
        </div>

        <div class="card">
            <h3>Waiting Patients</h3>
            <p><?php echo $waiting_patients; ?></p>
        </div>

    </div>

    <!-- Quick Actions -->

    <div class="quick-actions">

        <h2>Quick Actions</h2>

        <a href="../patient/register.php">
            Add New Patient
        </a>

        <a href="../patient/book_appointment.php">
            Book Appointment
        </a>

        <a href="../patient/patient_list.php">
            Manage Patients
        </a>

        <a href="../patient/doctor_list.php">
            Manage Doctors
        </a>

        <a href="../patient/queue_display.php">
            Open Queue Display
        </a>

        <a href="create_admin.php">
            Add New Admin
        </a>

        <a href="admin_list.php">
            Manage Admins
        </a>

    </div>

</div>

</body>
</html>