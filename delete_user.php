<?php
require_once "auth_check.php";
require_staff("Only staff members are allowed to delete users.");

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lab_5b";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$matric = trim($_GET["matric"] ?? "");

if ($matric !== "") {
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: display_user.php");
exit;
?>
