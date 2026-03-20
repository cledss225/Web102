<?php 
include 'db.php';
// Siguraduhin na may session_start() sa db.php
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        /* Karagdagang style para sa Menu Cards na wala sa style.css */
        .menu-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            text-decoration: none !important;
            transition: all 0.3s ease;
            display: block;
            height: 100%;
        }
        .menu-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            background: #f1f5f9;
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            transition: 0.3s;
        }
        .menu-card:hover .icon-box {
            background: var(--primary);
            color: white;
        }
    </style>
</head>
<body>

<div class="main-layout">
    <aside id="sidebar">
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-bottom: 2.5rem; display: flex; align-items: center; gap: 10px;">
            <span></span> A.M.S
        </div>
        <nav>
            
            <a href="teacher_dashboard.php" class="nav-link active">🏠 Dashboard</a>
            <a href="take_attendance.php" class="nav-link">📝 Take Attendance</a>
            <a href="view_report.php" class="nav-link">📊 View Reports</a>
            <a href="add_student.php" class="nav-link">➕ Add Student</a>
            <a href="create_teacher.php" class="nav-link">🧑‍🏫 Add Teacher</a>
            <a href="teacher_profile.php" class="nav-link">👤 My Profile</a>
            <a href="logout.php" class="nav-link mt-5" style="color: #ef4444;">🚪 Logout</a>
        </nav>
    </aside>

    <main>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
            <div>
                <h1 style="font-size: 1.75rem; font-weight: 700; margin: 0;">Hello, <?= $_SESSION['full_name'] ?>! 👋</h1>
                <p style="color: var(--text-muted); margin: 5px 0 0 0;">Here is your class overview for today.</p>
            </div>
            <div style="text-align: right;">
                <div style="font-weight: 600; color: var(--text-main);"><?php echo date('F d, Y'); ?></div>
                <div style="font-size: 0.85rem; color: var(--primary); font-weight: 600;">TEACHER PORTAL</div>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <a href="take_attendance.php" class="menu-card">
                    <div class="icon-box">📝</div>
                    <h4 style="color: var(--text-main); font-weight: 700;">Take Attendance</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Mark the students who entered today.</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="view_report.php" class="menu-card">
                    <div class="icon-box">📊</div>
                    <h4 style="color: var(--text-main); font-weight: 700;">View Reports</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Review the attendance history of your classes.</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="add_student.php" class="menu-card">
                    <div class="icon-box">➕</div>
                    <h4 style="color: var(--text-main); font-weight: 700;">Add Student</h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Register new students in the system.</p>
                </a>
            </div>
        </div>

        <div class="card mt-5" style="border-left: 5px solid var(--primary);">
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="font-size: 1.5rem;">💡</span>
                <div>
                    <h5 style="margin: 0; font-weight: 700;">Quick Tip</h5>
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Make sure to save the attendance before logging out to prevent data loss.</p>
                </div>
            </div>
        </div>
    </main>
</div>

<button id="menuToggle" style="position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; border-radius: 50%; background: var(--primary); color: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2); z-index: 1000; display: none;">☰</button>

<script>
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

function toggleMenu() {
    const isOpen = sidebar.style.left === '0px';
    sidebar.style.left = isOpen ? '-260px' : '0px';
}

menuToggle.addEventListener('click', toggleMenu);

function handleResize() {
    if (window.innerWidth >= 1024) {
        sidebar.style.left = '0';
        menuToggle.style.display = 'none';
    } else {
        sidebar.style.left = '-260px';
        menuToggle.style.display = 'block';
    }
}

window.addEventListener('resize', handleResize);
handleResize();
</script>

</body>
</html>