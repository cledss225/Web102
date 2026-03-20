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
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        $msg = "<div class='alert-custom' style='background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 15px;'>❌ Username already exists.</div>";
    } else {
        $sql = "INSERT INTO users (full_name, username, password, role) VALUES ('$fullname', '$username', '$password', 'teacher')";
        if ($conn->query($sql)) {
            $msg = "<div class='alert-custom' style='background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; padding: 10px; border-radius: 8px; margin-bottom: 15px;'>✅ Faculty registered successfully.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <title>Add Teacher | AMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --sidebar-bg: #ffffff;
            --card: #1e293b;
            --accent: #60a5fa;
            --text-dark: #1e293b;
            --text-muted: #94a3b8;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--bg);
            font-family: 'Inter', sans-serif;
            display: flex; /* Ito ang nagpapadikit sa sidebar at main content */
            min-height: 100vh;
        }

        /* --- SIDEBAR STYLING --- */
        #sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            padding: 2rem 1.5rem;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 100;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: #6366f1;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 10px;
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
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            background: #f1f5f9;
            color: #6366f1;
        }

        .nav-link.logout {
            margin-top: auto;
            color: #ef4444;
        }

        /* --- MAIN CONTENT STYLING --- */
        .main-content {
            flex: 1;
            margin-left: 280px; /* Space para sa fixed sidebar */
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

        .card-subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 2.5rem;
        }

        .form-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid #334155;
            color: white;
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-bottom-color: var(--accent);
        }

        .btn-register {
            width: 100%;
            padding: 1rem;
            background: var(--accent);
            color: var(--bg);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            margin-top: 1.5rem;
            transition: 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(96, 165, 250, 0.3);
        }
    </style>
</head>
<body>

    <aside id="sidebar">
        <div class="sidebar-brand">
            <span style="font-size: 1.8rem;">📋</span> A.M.S
        </div>
        <nav>
            <a href="teacher_dashboard.php" class="nav-link">🏠 Dashboard</a>
            <a href="take_attendance.php" class="nav-link">📝 Take Attendance</a>
            <a href="view_reports.php" class="nav-link">📊 View Reports</a>
            <a href="add_student.php" class="nav-link">➕ Add Student</a>
            <a href="add_teacher.php" class="nav-link active">🧑‍🏫 Add Teacher</a>
            <a href="teacher_profile.php" class="nav-link">👤 My Profile</a>
            
            <a href="logout.php" class="nav-link logout" style="margin-top: 5rem;">🚪 Logout</a>
        </nav>
    </aside>

    <div class="main-content">
        
        <div class="registration-card">
            <div class="icon-box">🏛️</div>
            <h2 class="card-title">Add New Teacher</h2>
            <p class="card-subtitle">Register a new faculty account to the system.</p>

            <?= $msg ?>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="e.g. Prof. Maria Clara" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="e.g. mclara2026" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-register">Complete Registration</button>
            </form>
            
            <a href="teacher_dashboard.php" style="display: block; margin-top: 1.5rem; color: var(--text-muted); text-decoration: none; font-size: 0.8rem;">← Back to Dashboard</a>
        </div>
    </div>

</body>
</html>