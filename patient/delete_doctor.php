<?php
session_start();

require_once "../config/database.php";

// Check Admin Login
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin/login.php");
    exit;
}

// Allow only POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request!");
}

// Verify CSRF Token
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Security Check Failed!");
}

// Check Doctor ID
if (!isset($_POST["id"]) || !ctype_digit($_POST["id"])) {
    die("Invalid Doctor ID!");
}

$id = (int) $_POST["id"];

try {

    $stmt = $conn->prepare(
        "DELETE FROM doctors WHERE doctor_id = ?"
    );

    $stmt->execute([$id]);

    header("Location: doctor_list.php");
    exit;

} catch (PDOException $e) {

    die("Doctor cannot be deleted because appointments are linked to this doctor.");

}
?>