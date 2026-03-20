<?php
include 'db.php';
// Siguraduhin na may session_start(); sa db.php mo. Kung wala, i-uncomment ang line sa ibaba:
// session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Hanapin ang user sa database
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // I-verify ang hashed password
        if (password_verify($password, $user['password'])) {
            // I-save ang user info sa Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // DITO ANG PAGPILI NG DASHBOARD:
            if ($user['role'] == 'teacher') {
                header("Location: teacher_dashboard.php");
            } else if ($user['role'] == 'student') {
                header("Location: student_dashboard.php");
            }
            exit();
        } else {
            header("Location: index.php?error=Wrong Password!");
        }
    } else {
        header("Location: index.php?error=Username not found!");
    }
} else {
    header("Location: index.php");
}
?>