<?php
require_once "../config/database.php";

// Currently Called Patients
$sql = "SELECT
            appointments.token_number,
            patients.full_name,
            doctors.doctor_name,
            doctors.department
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        WHERE appointments.status = 'Called'
        AND appointments.appointment_date = CURDATE()
        ORDER BY appointments.appointment_id DESC";

$called = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Waiting Patients
$sql = "SELECT
            appointments.token_number,
            patients.full_name,
            doctors.doctor_name,
            doctors.department
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        WHERE appointments.status = 'Waiting'
        AND appointments.appointment_date = CURDATE()
        ORDER BY appointments.doctor_id,
                 appointments.token_number ASC";

$waiting = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Completed Appointments
$stmt = $conn->query(
    "SELECT COUNT(*)
     FROM appointments
     WHERE status = 'Completed'
     AND appointment_date = CURDATE()"
);

$completed = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Queue - Live Display</title>

<meta http-equiv="refresh" content="10">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.header {
    background: #1e40af;
    color: white;
    padding: 25px 40px;
    text-align: center;
}

.header h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.header p {
    font-size: 15px;
    color: #dbeafe;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 35px auto;
}

.section-title {
    font-size: 23px;
    margin-bottom: 20px;
    color: #1e3a8a;
}

.now-serving {
    background: white;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    margin-bottom: 35px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.now-serving h2 {
    color: #1e40af;
    margin-bottom: 20px;
}

.token-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.token-card {
    background: #dbeafe;
    border: 2px solid #2563eb;
    border-radius: 12px;
    padding: 25px;
    min-width: 220px;
}

.token-number {
    font-size: 55px;
    font-weight: bold;
    color: #1d4ed8;
    margin: 12px 0;
}

.token-card p {
    margin: 7px 0;
}

.empty-message {
    color: #64748b;
    padding: 20px;
}

.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 35px;
}

.stat-card {
    flex: 1;
    background: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
}

.stat-card h3 {
    color: #64748b;
    font-size: 16px;
}

.stat-card p {
    font-size: 35px;
    font-weight: bold;
    color: #2563eb;
    margin-top: 12px;
}

.table-container {
    background: white;
    border-radius: 12px;
    padding: 20px;
    overflow-x: auto;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th {
    background: #1e40af;
    color: white;
    padding: 15px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
}

tr:hover {
    background: #eff6ff;
}

.status {
    background: #fef3c7;
    color: #92400e;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}

@media(max-width: 700px) {
    .stats {
        flex-direction: column;
    }

    .header h1 {
        font-size: 23px;
    }

    .container {
        width: 95%;
    }
}

</style>

</head>

<body>

<div class="header">

    <h1>Smart Queue Token System</h1>

    <p>Hospital Live Queue Display</p>

</div>

<div class="container">

    <!-- Currently Called -->

    <div class="now-serving">

        <h2>NOW SERVING</h2>

        <div class="token-container">

            <?php if (count($called) > 0) { ?>

                <?php foreach ($called as $patient) { ?>

                    <div class="token-card">

                        <h3>Token Number</h3>

                        <div class="token-number">
                            <?php echo htmlspecialchars((string)$patient['token_number']); ?>
                        </div>

                        <p>
                            <?php echo htmlspecialchars($patient['full_name']); ?>
                        </p>

                        <p>
                            <?php echo htmlspecialchars($patient['doctor_name']); ?>
                        </p>

                        <p>
                            <?php echo htmlspecialchars($patient['department']); ?>
                        </p>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="empty-message">
                    No Patient Currently Called
                </p>

            <?php } ?>

        </div>

    </div>


    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">

            <h3>Waiting Patients</h3>

            <p><?php echo count($waiting); ?></p>

        </div>

        <div class="stat-card">

            <h3>Completed Today</h3>

            <p><?php echo htmlspecialchars((string)$completed); ?></p>

        </div>

    </div>


    <!-- Waiting List -->

    <h2 class="section-title">
        Waiting Patients
    </h2>

    <div class="table-container">

        <table>

            <tr>
                <th>Token Number</th>
                <th>Patient Name</th>
                <th>Doctor</th>
                <th>Department</th>
                <th>Status</th>
            </tr>

            <?php if (count($waiting) > 0) { ?>

                <?php foreach ($waiting as $patient) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars((string)$patient['token_number']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['doctor_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($patient['department']); ?>
                        </td>

                        <td>
                            <span class="status">Waiting</span>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5" style="text-align:center;">
                        No Waiting Patients
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<div class="footer">

    Smart Queue Token System | Hospital Management

    <br><br>

    Page automatically refreshes every 10 seconds.

</div>

</body>
</html>