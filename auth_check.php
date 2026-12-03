<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

function is_staff(): bool
{
    $role = strtolower(trim($_SESSION["role"] ?? $_SESSION["accessLevel"] ?? ""));
    return in_array($role, ["admin", "staff"], true);
}

function deny_access(string $message = "Only staff members are allowed to perform this action."): void
{
    http_response_code(403);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h1>Access Denied</h1>
                <p class="card-subtitle">Insufficient permissions.</p>
            </div>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <div class="form-actions">
                <a href="display_user.php" class="btn btn-primary">Back to Users List</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </main>
</body>
</html>
    <?php
    exit;
}

function require_staff(string $message = "Only staff members are allowed to perform this action."): void
{
    if (!is_staff()) {
        deny_access($message);
    }
}