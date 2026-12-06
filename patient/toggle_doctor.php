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

// CSRF Token Check
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Security Check Failed!");
}

// Doctor ID Check
if (!isset($_POST["id"]) || !ctype_digit($_POST["id"])) {
    die("Invalid Doctor ID!");
}

$id = (int) $_POST["id"];

// Toggle Availability
$stmt = $conn->prepare(
    "UPDATE doctors
     SET available = CASE
        WHEN available = 1 THEN 0
        ELSE 1
     END
     WHERE doctor_id = ?"
);

$stmt->execute([$id]);

header("Location: doctor_list.php");
exit;
?>