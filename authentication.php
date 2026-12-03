<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lab_5b";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ? LIMIT 1");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    $authenticated = false;

    if ($result && $row = $result->fetch_assoc()) {
        // Supports hashed passwords from password_hash() as well as plain-text if entered directly in SQL
        if (password_verify($password, $row["password"]) || hash_equals($row["password"], $password)) {
            $authenticated = true;
            $_SESSION["matric"] = $row["matric"];
            $_SESSION["name"] = $row["name"];
            $_SESSION["role"] = $row["role"];
        }
    }

    $stmt->close();
    $conn->close();

    if ($authenticated) {
        header("Location: display_user.php");
        exit;
    } else {
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Failed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h1>Login Failed</h1>
            </div>
            <div class="alert alert-error">
                Invalid username or password, try <a href="login.php">login</a> again.
            </div>
            <div class="form-actions">
                <a href="login.php" class="btn btn-primary btn-full">Back to Login</a>
            </div>
        </div>
    </main>
</body>
</html>
        <?php
        exit;
    }
}

$conn->close();
header("Location: login.php");
exit;
?>