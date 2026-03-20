<?php 
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Kunin ang Stats para sa Dashboard Cards
$total_days = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$student_id")->fetch_assoc()['c'];
$present_days = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$student_id AND status='present'")->fetch_assoc()['c'];
$absent_days = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE student_id=$student_id AND status='absent'")->fetch_assoc()['c'];
$percent = $total_days ? round(($present_days / $total_days) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="tl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - WAWADUP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        body { background: #f8fafc; }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .icon-box {
            width: 45px; height: 45px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 1rem;
        }

        /* Table Design */
        .attendance-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .table thead th {
            background: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1.2rem;
            border: none;
        }
        .table tbody td { padding: 1.2rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        /* Status Badge */
        .badge-present { background: #dcfce7; color: #166534; border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600; }
        .badge-absent { background: #fee2e2; color: #991b1b; border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="main-layout">
    <aside id="sidebar">
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-bottom: 2.5rem;">
            <span>🎓</span> A.M.S Student
        </div>
        <nav>
            <a href="student_dashboard.php" class="nav-link active">🏠 My Attendance</a>
            <a href="profile.php" class="nav-link">👤 My Profile</a>
            <a href="logout.php" class="nav-link mt-5" style="color: #ef4444;">🚪 Logout</a>
        </nav>
    </aside>

    <main>
        <div class="container-fluid">
            <div class="mb-5">
                <h2 style="font-weight: 800; color: #1e293b; margin: 0;">HELLO!, <?= $_SESSION['full_name'] ?>! 👋</h2>
                <p style="color: #64748b;">Here is your attendance record for this semester.</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon-box" style="background: #eff6ff; color: #3b82f6;">📅</div>
                        <small class="text-muted d-block mb-1">Total Classes</small>
                        <h3 class="fw-bold m-0"><?= $total_days ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon-box" style="background: #dcfce7; color: #10b981;">✅</div>
                        <small class="text-muted d-block mb-1">Present</small>
                        <h3 class="fw-bold m-0 text-success"><?= $present_days ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon-box" style="background: #fee2e2; color: #ef4444;">❌</div>
                        <small class="text-muted d-block mb-1">Absences</small>
                        <h3 class="fw-bold m-0 text-danger"><?= $absent_days ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: var(--primary); color: white;">
                        <div class="icon-box" style="background: rgba(255,255,255,0.2); color: white;">📈</div>
                        <small style="opacity: 0.8;" class="d-block mb-1">Attendance Rate</small>
                        <h3 class="fw-bold m-0"><?= $percent ?>%</h3>
                    </div>
                </div>
            </div>

            <h4 class="mb-4" style="font-weight: 700; color: #1e293b;">Recent Attendance History</h4>
            <div class="attendance-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Petsa</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $history = $conn->query("SELECT * FROM attendance WHERE student_id=$student_id ORDER BY attendance_date DESC");
                            if ($history->num_rows > 0) {
                                while($row = $history->fetch_assoc()) {
                                    $is_present = ($row['status'] == 'present');
                                    $status_label = $is_present ? "Present" : "Absent";
                                    $status_class = $is_present ? "badge-present" : "badge-absent";
                                    
                                    echo "<tr>
                                            <td class='fw-bold'>".date('F d, Y', strtotime($row['attendance_date']))."</td>
                                            <td><span class='$status_class'>$status_label</span></td>
                                            <td class='text-muted small'>".($is_present ? "Keep it up!" : "Try not to be absent!.") ."</td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center p-5 text-muted'>No attendance record yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<button id="menuToggle" style="position: fixed; bottom: 20px; right: 20px; width: 55px; height: 55px; border-radius: 50%; background: var(--primary); color: white; border: none; z-index: 1000; display: none; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">☰</button>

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