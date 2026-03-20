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
    <title>Take Attendance - Teacher Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        body {
            background: #f8fafc;
        }

        .attendance-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        /* Custom Modern Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        input[type="checkbox"] {
            width: 24px;
            height: 24px;
            cursor: pointer;
            accent-color: var(--primary);
            border-radius: 6px;
        }

        .table thead th {
            background: #f1f5f9;
            color: var(--text-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            padding: 1.2rem;
        }

        .table tbody td {
            padding: 1.2rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .student-info .name {
            font-weight: 700;
            color: var(--text-main);
            display: block;
        }

        .student-info .id-tag {
            font-size: 0.75rem;
            color: var(--text-muted);
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 4px;
        }

        .btn-save {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.8rem 2.5rem;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }

        .date-badge {
            background: white;
            border: 1px solid var(--border);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            color: var(--primary);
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
            <a href="teacher_dashboard.php" class="nav-link">🏠 Dashboard</a>
            <a href="take_attendance.php" class="nav-link active">📝 Take Attendance</a>
            <a href="view_report.php" class="nav-link">📊 View Reports</a>
            <a href="add_student.php" class="nav-link">➕ Add Student</a>
            <a href="create_teacher.php" class="nav-link">🧑‍🏫 Add Teacher</a>
            <a href="teacher_profile.php" class="nav-link">👤 My Profile</a>
            <a href="logout.php" class="nav-link mt-5" style="color: #ef4444;">🚪 Logout</a>
        </nav>
    </aside>

    <main>
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 style="font-weight: 800; color: var(--text-main); margin: 0;">Class Attendance</h2>
                    <p style="color: var(--text-muted); margin: 0;">Mark the students who came in today.</p>
                </div>
                <div class="date-badge shadow-sm">
                    📅 <?= date('F d, Y') ?>
                </div>
            </div>

            <div class="attendance-card">
                <form method="POST" action="save_attendance.php">
                    <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Student Details</th>
                                    <th class="text-center" style="width: 150px;">
                                        Present <br>
                                        <input type="checkbox" id="selectAll" class="mt-2" onclick="toggleAll(this)">
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY full_name ASC");
                                if($res && $res->num_rows > 0) {
                                    while ($row = $res->fetch_assoc()) {
                                        echo "<tr>
                                            <td>
                                                <div class='student-info'>
                                                    <span class='name'>{$row['full_name']}</span>
                                                    <span class='id-tag'>ID: {$row['id']}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class='checkbox-wrapper'>
                                                    <input type='checkbox' class='student-checkbox' name='present[{$row['id']}]' value='present'>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='2' class='text-center p-5 text-muted'>Walang estudyanteng nahanap sa database.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-save shadow">💾 Save Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<button id="menuToggle" style="position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; border-radius: 50%; background: var(--primary); color: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2); z-index: 1000; display: none;">☰</button>

<script>
// Sidebar Logic
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

function toggleMenu() {
    const isOpen = sidebar.style.left === '0px';
    sidebar.style.left = isOpen ? '-260px' : '0px';
}

menuToggle.addEventListener('click', toggleMenu);

// Select All Logic
function toggleAll(source) {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = source.checked;
    });
}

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