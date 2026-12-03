<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION["matric"]);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lab_5b";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    if ($matric === "" || $name === "" || $password === "" || $role === "") {
        $message = "Please fill in all fields and select a role.";
    } elseif (strlen($matric) > 10) {
        $message = "Error: Matric number must be 10 characters or fewer.";
    } else {
        // Hash the password before storing in the database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

            if ($stmt->execute()) {
                $isSuccess = true;
                $message = "New record created successfully.";
            } else {
                if ($conn->errno === 1062) {
                    $message = "Error: A user with that Matric number already exists.";
                } else {
                    $message = "Error inserting record: " . htmlspecialchars($stmt->error);
                }
            }

            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $message = "Error: A user with that Matric number already exists.";
            } else {
                $message = "Error inserting record: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h1>Registration Status</h1>
            </div>
            <?php if ($message !== ""): ?>
                <div class="alert <?php echo $isSuccess ? "alert-success" : "alert-error"; ?>">
                    <?php echo $message; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-error">No registration data submitted.</div>
            <?php endif; ?>
            <div class="form-actions">
                <?php if ($isLoggedIn): ?>
                    <a href="display_user.php" class="btn btn-primary">View Users</a>
                    <a href="register.php" class="btn btn-secondary">Add Another User</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Go to Login</a>
                    <a href="register.php" class="btn btn-secondary">Register Another</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>