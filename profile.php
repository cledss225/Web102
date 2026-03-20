<?php 
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$user_query = $conn->query("SELECT * FROM users WHERE id=$student_id");
$user = $user_query->fetch_assoc();

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass === $confirm_pass) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hashed' WHERE id=$student_id");
        $msg = "<div class='alert' style='background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981;'>✅ Password successfully updated.</div>";
    } else {
        $msg = "<div class='alert' style='background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444;'>❌ Passwords do not match.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | WAWADUP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        body { background: #0f172a; color: #f8fafc; }

        .profile-card-unified {
            background: #1e293b; /* Terno sa sidebar/cards mo */
            border: 1px solid #334155;
            border-radius: 20px;
            overflow: hidden;
            max-width: 900px;
            margin: 2rem auto;
            display: flex;
            flex-wrap: wrap;
        }

        .profile-hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 3rem;
            flex: 1;
            min-width: 300px;
            text-align: center;
            border-right: 1px solid #334155;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .profile-details {
            padding: 3rem;
            flex: 1.5;
            min-width: 300px;
            background: #1e293b;
        }

        .elegant-avatar {
            width: 120px;
            height: 120px;
            border: 3px solid #60a5fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #60a5fa;
            margin-bottom: 1.5rem;
            background: rgba(96, 165, 250, 0.1);
        }

        .serif-title {
            font-family: 'Playfair Display', serif;
            color: #f8fafc;
            margin-bottom: 0.5rem;
        }

        .info-group {
            margin-bottom: 1.5rem;
        }

        .info-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #94a3b8;
            margin-bottom: 0.3rem;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 500;
            color: #60a5fa;
        }

        /* Elegant Inputs (Dark Version) */
        .elegant-input {
            background: transparent;
            border: none;
            border-bottom: 1px solid #334155;
            color: white;
            padding: 0.8rem 0;
            width: 100%;
            margin-bottom: 1.5rem;
            border-radius: 0;
            outline: none;
            transition: 0.3s;
        }

        .elegant-input:focus {
            border-bottom: 1px solid #60a5fa;
        }

        .btn-update {
            background: #60a5fa;
            color: #0f172a;
            border: none;
            padding: 1rem 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 8px;
            width: 100%;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(96, 165, 250, 0.4);
        }

        .status-badge {
            background: rgba(96, 165, 250, 0.1);
            color: #60a5fa;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid rgba(96, 165, 250, 0.3);
        }
    </style>
</head>
<body>

<div class="main-layout">
    <aside id="sidebar">
        <div style="font-size: 1.5rem; font-weight: 800; color: #60a5fa; margin-bottom: 2.5rem;">
            <span>🎓</span> A.M.S Student
        </div>
        <nav>
            <a href="student_dashboard.php" class="nav-link" style="color: #091413;">🏠 My Attendance</a>
            <a href="profile.php" class="nav-link active" style="color: #091413;">👤 My Profile</a>
            <a href="logout.php" class="nav-link mt-5" style="color: #ef4444;">🚪 Logout</a>
        </nav>
    </aside>

    <main>
        <div class="container-fluid">
            <div class="mb-4">
                <a href="student_dashboard.php" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Back to Dashboard</a>
            </div>

            <?= $msg ?>

            <div class="profile-card-unified shadow-lg">
                <div class="profile-hero">
                    <div class="elegant-avatar">
                        <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                    </div>
                    <h2 class="serif-title"><?= $user['full_name'] ?></h2>
                    <span class="status-badge">REGULAR STUDENT</span>
                </div>

                <div class="profile-details">
                    <h4 class="serif-title mb-4" style="font-size: 1.5rem;">Personal Settings</h4>
                    
                    <div class="row">
                        <div class="col-md-6 info-group">
                            <div class="info-label">Student ID</div>
                            <div class="info-value">#<?= $user['id'] ?></div>
                        </div>
                        <div class="col-md-6 info-group">
                            <div class="info-label">System Username</div>
                            <div class="info-value">@<?= $user['username'] ?></div>
                        </div>
                    </div>

                    <hr style="border-color: #334155; margin: 1.5rem 0;">

                    <h4 class="serif-title mb-4" style="font-size: 1.2rem;">Change Password</h4>
                    <form method="POST">
                        <div class="info-label">New Password</div>
                        <input type="password" name="new_password" class="elegant-input" placeholder="Enter new password" required>
                        
                        <div class="info-label">Confirm Password</div>
                        <input type="password" name="confirm_password" class="elegant-input" placeholder="Confirm new password" required>
                        
                        <button type="submit" class="btn-update mt-2">Update Credentials</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>