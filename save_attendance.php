<?php
include 'db.php';
$date = $_POST['date'];

$conn->query("DELETE FROM attendance WHERE attendance_date='$date'"); // avoid duplicate

foreach ($_POST['present'] ?? [] as $student_id => $val) {
    $conn->query("INSERT INTO attendance (student_id, attendance_date, status) 
                  VALUES ($student_id, '$date', 'present')");
}

// absent yung walang check
$res = $conn->query("SELECT id FROM users WHERE role='student'");
while ($row = $res->fetch_assoc()) {
    $sid = $row['id'];
    if (!isset($_POST['present'][$sid])) {
        $conn->query("INSERT INTO attendance (student_id, attendance_date, status) 
                      VALUES ($sid, '$date', 'absent')");
    }
}
header("Location: view_report.php");
?>