<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="card">
            <div class="card-header">
                <h1>Login</h1>
                <p class="card-subtitle">Sign in with your matric number and password.</p>
            </div>

            <form action="authentication.php" method="POST">
                <div class="form-group">
                    <label for="matric">Matric</label>
                    <input type="text" id="matric" name="matric" placeholder="Enter your matric number" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="login" class="btn btn-primary btn-full">Login</button>
                </div>
            </form>

            <p class="card-footer"><a href="register.php">Register</a> here if you have not.</p>
        </div>
    </main>
</body>
</html>