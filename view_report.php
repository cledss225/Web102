<?php 
include 'db.php';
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
    <title>Attendance Reports - Teacher Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        body {
            background: #f8fafc; /* Ultra light gray background */
        }
        
        .report-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .table th {
            background: #f1f5f9;
            color: var(--text-muted);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border: none;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            color: var(--text-main);
            border-bottom: 1px solid #f1f5f9;
        }

        /* Search Bar Customization */
        .search-container {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 5px 15px;
            display: flex;
            align-items: center;
            max-width: 350px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .search-container input {
            border: none;
            outline: none;
            width: 100%;
            padding: 8px;
            font-size: 0.9rem;
        }

        .progress {
            background-color: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .student-name {
            font-weight: 600;
            color: var(--primary);
        }

        .stats-badge {
            font-family: 'Monaco', monospace;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            background: #eff6ff;
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="main-layout">
    <aside id="sidebar">
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-bottom: 2.5rem; display: flex; align-items: center; gap: 10px;">
            <span>📊</span> AMS
        </div>
        <nav>
            <a href="teacher_dashboard.php" class="nav-link">🏠 Dashboard</a>
            <a href="take_attendance.php" class="nav-link">📝 Take Attendance</a>
            <a href="view_report.php" class="nav-link active">📊 View Reports</a>
            <a href="add_student.php" class="nav-link">➕ Add Student</a>
             <a href="create_teacher.php" class="nav-link">🧑‍🏫 Add Teacher</a>
            <a href="teacher_profile.php" class="nav-link">👤 My Profile</a>
            <a href="logout.php" class="nav-link mt-5" style="color: #ef4444;">🚪 Logout</a>
        </nav>
    </aside>

    <main>
        <div class="container-fluid">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 style="font-weight: 800; color: var(--text-main); margin: 0;">Attendance Summary</h2>
                    <p style="color: var(--text-muted); margin: 0;">Check the total attendance of your students.</p>
                </div>
                
                <div class="search-container">
                    <span style="color: #94a3b8;">🔍</span>
                    <input type="text" id="searchInput" placeholder="Search by student name...">
                </div>
            </div>

            <div class="report-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Total Classes</th>
                                <th>Present</th>
                                <th>Attendance Rate</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceTable">
                            <?php
                            $students = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY full_name ASC");
                            while ($s = $students->fetch_assoc()) {
                                $id = $s['id'];
                                $total_res = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$id");
                                $total = $total_res ? $total_res->fetch_assoc()['c'] : 0;
                                
                                $present_res = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$id AND status='present'");
                                $present = $present_res ? $present_res->fetch_assoc()['c'] : 0;
                                
                                $percent = $total ? round(($present/$total)*100, 1) : 0;
                                
                                // Kulay base sa performance
                                $barColor = ($percent >= 75) ? '#10b981' : (($percent >= 50) ? '#f59e0b' : '#ef4444');
                                
                                echo "<tr>
                                    <td class='student-name'>{$s['full_name']}</td>
                                    <td><span style='color: #64748b;'>$total</span></td>
                                    <td><span class='stats-badge'>$present</span></td>
                                    <td style='min-width: 200px;'>
                                        <div class='d-flex align-items-center gap-3'>
                                            <div class='progress flex-grow-1' style='height: 10px;'>
                                                <div class='progress-bar' style='width: $percent%; background-color: $barColor;'></div>
                                            </div>
                                            <span style='font-weight: 700; font-size: 0.85rem; color: var(--text-main); min-width: 45px;'>$percent%</span>
                                        </div>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<button id="menuToggle" style="position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; border-radius: 50%; background: var(--primary); color: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2); z-index: 1000; display: none;">☰</button>

<script>
// Search Functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#attendanceTable tr');

    rows.forEach(row => {
        let studentName = row.cells[0].textContent.toLowerCase();
        row.style.display = studentName.includes(filter) ? "" : "none";
    });
});

// Sidebar Toggle Logic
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