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
    "SELECT COUNT(*) FROM appointments
     WHERE status = 'Waiting'
     AND appointment_date = CURDATE()"
)->fetchColumn();

$completed_today = $conn->query(
    "SELECT COUNT(*) FROM appointments
     WHERE status = 'Completed'
     AND appointment_date = CURDATE()"
)->fetchColumn();

// Now Serving
$now_serving = $conn->query(
    "SELECT appointments.token_number,
            patients.full_name,
            doctors.doctor_name,
            doctors.department
     FROM appointments
     JOIN patients
     ON appointments.patient_id = patients.patient_id
     JOIN doctors
     ON appointments.doctor_id = doctors.doctor_id
     WHERE appointments.status = 'Called'
     AND appointments.appointment_date = CURDATE()
     ORDER BY appointments.appointment_id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Waiting Queue
$waiting_queue = $conn->query(
    "SELECT appointments.token_number,
            patients.full_name,
            doctors.doctor_name,
            doctors.department
     FROM appointments
     JOIN patients
     ON appointments.patient_id = patients.patient_id
     JOIN doctors
     ON appointments.doctor_id = doctors.doctor_id
     WHERE appointments.status = 'Waiting'
     AND appointments.appointment_date = CURDATE()
     ORDER BY appointments.doctor_id,
              appointments.token_number"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .queue-section {
            margin-top: 30px;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }

        .queue-section h2 {
            color: #2346a0;
        }

        .serving-card {
            background: #e1edff;
            border: 2px solid #3478e5;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            max-width: 300px;
            margin: 20px auto;
        }

        .serving-card h1 {
            color: #2458c5;
            font-size: 45px;
        }

        .queue-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .queue-table th,
        .queue-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .queue-table th {
            background: #2346a0;
            color: white;
        }

        .refresh-btn {
            background: #2346a0;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .no-data {
            text-align: center;
            padding: 15px;
            color: gray;
        }
    </style>
</head>

<body>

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

<div class="main-content">

    <h1>Smart Queue Token System</h1>

    <h2>Admin Dashboard</h2>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!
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

        <div class="card">
            <h3>Completed Today</h3>
            <p><?php echo $completed_today; ?></p>
        </div>

    </div>

    <!-- Quick Actions -->

    <div class="quick-actions">

        <h2>Quick Actions</h2>

        <a href="../patient/register.php">Add New Patient</a>

        <a href="../patient/book_appointment.php">Book Appointment</a>

        <a href="../patient/patient_list.php">Manage Patients</a>

        <a href="../patient/doctor_list.php">Manage Doctors</a>

        <a href="../patient/queue_display.php">Open Queue Display</a>

        <a href="create_admin.php">Add New Admin</a>

        <a href="admin_list.php">Manage Admins</a>

    </div>

    <!-- Live Queue -->

    <div class="queue-section">

        <h2>Live Queue Display</h2>

        <button class="refresh-btn" onclick="location.reload()">
            Refresh Queue
        </button>

        <h3 style="text-align:center;">NOW SERVING</h3>

        <?php if (count($now_serving) > 0): ?>

            <?php foreach ($now_serving as $patient): ?>

                <div class="serving-card">

                    <h3>Token Number</h3>

                    <h1>
                        <?php echo htmlspecialchars(
                            str_pad($patient["token_number"], 4, "0", STR_PAD_LEFT)
                        ); ?>
                    </h1>

                    <p>
                        <?php echo htmlspecialchars($patient["full_name"]); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($patient["doctor_name"]); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($patient["department"]); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="no-data">No Patient Currently Being Served</p>

        <?php endif; ?>

        <h2>Waiting Patients</h2>

        <table class="queue-table">

            <tr>
                <th>Token</th>
                <th>Patient Name</th>
                <th>Doctor</th>
                <th>Department</th>
            </tr>

            <?php if (count($waiting_queue) > 0): ?>

                <?php foreach ($waiting_queue as $patient): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars(
                                str_pad($patient["token_number"], 4, "0", STR_PAD_LEFT)
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient["doctor_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient["department"]); ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">No Waiting Patients</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>