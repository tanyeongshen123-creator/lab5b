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

// Handle inline Access Level update by staff
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["quick_role_update"])) {
    require_staff("Only staff members are allowed to change access levels.");

    $targetMatric = trim($_POST["target_matric"] ?? "");
    $newRole = strtolower(trim($_POST["new_role"] ?? ""));
    $allowedRoles = ["student", "lecturer", "staff", "admin"];

    if ($targetMatric !== "" && in_array($newRole, $allowedRoles, true)) {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE matric = ?");
        $stmt->bind_param("ss", $newRole, $targetMatric);
        if ($stmt->execute() && $targetMatric === $_SESSION["matric"]) {
            $_SESSION["role"] = $newRole;
        }
        $stmt->close();
    }

    $conn->close();
    header("Location: display_user.php");
    exit;
}

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrapper">
        <div class="card card-wide">
            <div class="page-header">
                <div>
                    <h1>Users List</h1>
                    <p class="card-subtitle">Manage registered accounts and access levels.</p>
                </div>
                <div class="header-actions">
                    <?php if (!empty($_SESSION["name"])): ?>
                        <span class="user-pill">Signed in as <?php echo htmlspecialchars($_SESSION["name"]); ?></span>
                    <?php endif; ?>
                    <?php if (is_staff()): ?>
                        <a href="register.php" class="btn btn-primary btn-sm">Add User</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Matric</th>
                            <th>Name</th>
                            <th>Level</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <?php
                                    $matricParam = urlencode($row["matric"]);
                                    $isOwnRow = ($row["matric"] === $_SESSION["matric"]);
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td>
                                        <?php if (is_staff()): ?>
                                            <form method="POST" action="display_user.php" class="inline-role-form">
                                                <input type="hidden" name="quick_role_update" value="1">
                                                <input type="hidden" name="target_matric" value="<?php echo htmlspecialchars($row["matric"]); ?>">
                                                <select name="new_role" class="role-select" aria-label="Access level for <?php echo htmlspecialchars($row["name"]); ?>" onchange="this.form.submit()">
                                                    <option value="student" <?php echo ($row["role"] === "student") ? "selected" : ""; ?>>Student</option>
                                                    <option value="lecturer" <?php echo ($row["role"] === "lecturer") ? "selected" : ""; ?>>Lecturer</option>
                                                    <option value="staff" <?php echo ($row["role"] === "staff") ? "selected" : ""; ?>>Staff</option>
                                                    <option value="admin" <?php echo ($row["role"] === "admin") ? "selected" : ""; ?>>Admin</option>
                                                    <?php if (!in_array($row["role"], ["student", "lecturer", "staff", "admin"], true)): ?>
                                                        <option value="<?php echo htmlspecialchars($row["role"]); ?>" selected><?php echo htmlspecialchars($row["role"]); ?></option>
                                                    <?php endif; ?>
                                                </select>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge"><?php echo htmlspecialchars($row["role"]); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <?php if (is_staff()): ?>
                                                <a href="update_user.php?matric=<?php echo $matricParam; ?>" class="btn btn-sm btn-edit">Update</a>
                                                <a href="delete_user.php?matric=<?php echo $matricParam; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                            <?php elseif ($isOwnRow): ?>
                                                <a href="update_user.php?matric=<?php echo $matricParam; ?>" class="btn btn-sm btn-edit">Update</a>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-state">No records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
<?php
$conn->close();
?>