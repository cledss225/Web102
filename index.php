<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <title>Login - Attendance System</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body class="login-screen">
    <div class="card shadow" style="width: 100%; max-width: 400px; padding: 2.5rem;">
        <h2 style="text-align: center; margin-bottom: 1.5rem; color: #4f46e5;">📋 Attendance Management System</h2>
        
        <?php if(isset($_GET['error'])): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.875rem; text-align: center;">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div style="margin-bottom: 1.25rem;">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%;">Sign In</button>
        </form>
    </div>
</body>
</html>