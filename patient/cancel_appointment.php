<?php
session_start();

require_once "../config/database.php";

// Admin Login Check
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin/login.php");
    exit;
}

// POST Request Check
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request!");
}

// CSRF Security Check
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Security Check Failed!");
}

// Appointment ID Check
if (
    !isset($_POST["appointment_id"]) ||
    !ctype_digit($_POST["appointment_id"])
) {
    die("Invalid Appointment ID!");
}

$id = (int) $_POST["appointment_id"];

// Cancel Appointment
$stmt = $conn->prepare(
    "UPDATE appointments
     SET status = 'Cancelled'
     WHERE appointment_id = ? AND status = 'Waiting'"
);

$stmt->execute([$id]);

// Back to Appointment List
header("Location: my_appointments.php");
exit;
?>