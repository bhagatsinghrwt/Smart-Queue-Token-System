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

// Patient ID Check
if (
    !isset($_POST["patient_id"]) ||
    !ctype_digit($_POST["patient_id"])
) {
    die("Invalid Patient ID!");
}

$id = (int) $_POST["patient_id"];

// Delete Patient
try {
    $stmt = $conn->prepare(
        "DELETE FROM patients WHERE patient_id = ?"
    );

    $stmt->execute([$id]);

    header("Location: patient_list.php");
    exit;

} catch (PDOException $e) {
    die("Patient cannot be deleted because related records exist.");
}
?>