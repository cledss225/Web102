<?php 
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.php");
    exit();
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['full_name'];
    $username = $_POST['username'];
    // Default password para sa mga student, pwede nilang palitan sa profile nila
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        $msg = "<div class='alert-custom' style='background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 15px;'>❌ Username already exists.</div>";
    } else {
        // Siguraduhin na 'student' ang role dito
        $sql = "INSERT INTO users (full_name, username, password, role) VALUES ('$fullname', '$username', '$password', 'student')";
        if ($conn->query($sql)) {
            $msg = "<div class='alert-custom' style='background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; padding: 10px; border-radius: 8px; margin-bottom: 15px;'>✅ Student registered successfully.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <title>Add Student | AMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --sidebar-bg: #ffffff;
            --card: #1e293b;
            --accent: #6366f1; /* Purple accent gaya ng sa student portal mo */
            --text-muted: #94a3b8;
        }

        body {
            margin: 0;
            background-color: var(--bg);
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR SYNC --- */
        #sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            padding: 2rem 1.5rem;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 100;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.8rem 1rem;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: 0.3s;
        }

        .nav-link.active {
            background: #f1f5f9;
            color: var(--accent);
            font-weight: 600;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .registration-card {
            background: var(--card);
            width: 100%;
            max-width: 500px;
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .icon-box {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .form-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid #334155;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-bottom-color: var(--accent);
        }

        .btn-register {
            width: 100%;
            padding: 1rem;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 1.5rem;
            transition: 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>
<body>

    <aside id="sidebar">
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--accent); margin-bottom: 3rem;">📋 A.M.S</div>
        <nav>
            <a href="teacher_dashboard.php" class="nav-link">🏠 Dashboard</a>
            <a href="take_attendance.php" class="nav-link">📝 Take Attendance</a>
            <a href="view_reports.php" class="nav-link">📊 View Reports</a>
            <a href="add_student.php" class="nav-link active">➕ Add Student</a>
            <a href="add_teacher.php" class="nav-link">🧑‍🏫 Add Teacher</a>
            <a href="teacher_profile.php" class="nav-link">👤 My Profile</a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="registration-card">
            <div class="icon-box">👨‍🎓</div>
            <h2 class="card-title">Student Registration</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Enroll a new student into the class.</p>

            <?= $msg ?>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="e.g. Juan Dela Cruz" required>
                </div>

                <div class="form-group">
                    <label>Username (Student ID)</label>
                    <input type="text" name="username" placeholder="e.g. student_2026" required>
                </div>

                <div class="form-group">
                    <label>Default Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-register">Register Student Account</button>
            </form>
        </div>
    </div>

</body>
</html>