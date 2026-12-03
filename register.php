<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION["matric"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h1>User Registration</h1>
                <p class="card-subtitle">Create a new user account.</p>
            </div>

            <form action="insert_user.php" method="POST">
                <div class="form-group">
                    <label for="matric">Matric</label>
                    <input type="text" id="matric" name="matric" maxlength="10" placeholder="e.g. A23CS0001" required>
                </div>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" maxlength="100" placeholder="Enter full name" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="">Please select</option>
                        <option value="student">Student</option>
                        <option value="lecturer">Lecturer</option>
                        <option value="staff">Staff</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="submit" class="btn btn-primary btn-full">Submit</button>
                </div>
            </form>

            <?php if ($isLoggedIn): ?>
                <p class="card-footer"><a href="display_user.php">Back to Users List</a></p>
            <?php else: ?>
                <p class="card-footer">Already registered? <a href="login.php">Back to Login</a></p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>