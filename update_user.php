<?php
require_once "auth_check.php";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lab_5b";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";
$staffUser = is_staff();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $originalMatric = trim($_POST["original_matric"] ?? "");

    if (!$staffUser && $originalMatric !== $_SESSION["matric"]) {
        $conn->close();
        deny_access("You are only allowed to update your own account.");
    }

    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $role = trim($_POST["role"] ?? "");

    if ($matric === "" || $name === "" || ($staffUser && $role === "")) {
        $error = "All fields are required.";
    } elseif (strlen($matric) > 10) {
        $error = "Matric number must be 10 characters or fewer.";
    } else {
        try {
            if ($staffUser) {
                $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
                $stmt->bind_param("ssss", $matric, $name, $role, $originalMatric);
            } else {
                // Lecturers and students can only update their own matric and name, not their role
                $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ? WHERE matric = ?");
                $stmt->bind_param("sss", $matric, $name, $originalMatric);
            }

            if ($stmt->execute()) {
                if ($originalMatric === $_SESSION["matric"]) {
                    $_SESSION["matric"] = $matric;
                    $_SESSION["name"] = $name;
                    if ($staffUser) {
                        $_SESSION["role"] = $role;
                    }
                }
                $stmt->close();
                $conn->close();
                header("Location: display_user.php");
                exit;
            } else {
                $error = "Failed to update record: " . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = "A user with that Matric number already exists.";
            } else {
                $error = "Failed to update record: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}

$matricTarget = $_GET["matric"] ?? ($_POST["original_matric"] ?? "");
if ($matricTarget === "") {
    $conn->close();
    header("Location: display_user.php");
    exit;
}

if (!$staffUser && $matricTarget !== $_SESSION["matric"]) {
    $conn->close();
    deny_access("You are only allowed to update your own account.");
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ? LIMIT 1");
$stmt->bind_param("s", $matricTarget);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$userData) {
    header("Location: display_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h2>Update User</h2>
                <p class="card-subtitle">
                    <?php echo $staffUser ? "Edit user details and access level." : "Update your personal details."; ?>
                </p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="update_user.php?matric=<?php echo urlencode($userData["matric"]); ?>" method="POST">
                <input type="hidden" name="original_matric" value="<?php echo htmlspecialchars($userData["matric"]); ?>">
                <div class="form-group">
                    <label for="matric">Matric</label>
                    <input type="text" id="matric" name="matric" maxlength="10" value="<?php echo htmlspecialchars($userData["matric"]); ?>" required>
                </div>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($userData["name"]); ?>" required>
                </div>
                <div class="form-group">
                    <label for="role">Access Level</label>
                    <?php if ($staffUser): ?>
                        <select id="role" name="role" required>
                            <option value="student" <?php echo ($userData["role"] === "student") ? "selected" : ""; ?>>Student</option>
                            <option value="lecturer" <?php echo ($userData["role"] === "lecturer") ? "selected" : ""; ?>>Lecturer</option>
                            <option value="staff" <?php echo ($userData["role"] === "staff") ? "selected" : ""; ?>>Staff</option>
                            <option value="admin" <?php echo ($userData["role"] === "admin") ? "selected" : ""; ?>>Admin</option>
                            <?php if (!in_array($userData["role"], ["student", "lecturer", "staff", "admin"], true)): ?>
                                <option value="<?php echo htmlspecialchars($userData["role"]); ?>" selected><?php echo htmlspecialchars($userData["role"]); ?></option>
                            <?php endif; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" id="role" value="<?php echo htmlspecialchars(ucfirst($userData["role"])); ?>" disabled>
                    <?php endif; ?>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="display_user.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>