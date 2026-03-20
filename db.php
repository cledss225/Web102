<?php
session_start();
$conn = new mysqli("localhost", "root", "root@123", "attendance_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>