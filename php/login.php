<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.html');
    exit();
}

$role = $_POST['role'] ?? 'student';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header('Location: ../index.html?error=1');
    exit();
}

if ($role === 'faculty') {
    if ($stmt = $conn->prepare('SELECT id, name, password FROM faculty WHERE email = ?')) {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $dbpass = $row['password'];
            if ((function_exists('password_verify') && password_verify($password, $dbpass)) || $password === $dbpass) {
                // clear student session if any
                unset($_SESSION['student_id']);
                unset($_SESSION['student_name']);
                session_regenerate_id(true);
                $_SESSION['faculty_id'] = $row['id'];
                $_SESSION['faculty_name'] = $row['name'];
                // redirect to faculty dashboard in the same `php/` folder
                header('Location: faculty_dashboard.php');
                exit();
            }
        }
    }
} else {
    $student_id = ctype_digit($email) ? intval($email) : 0;

    if ($stmt = $conn->prepare('SELECT id, name, password FROM students WHERE email = ? OR id = ?')) {
        $stmt->bind_param('si', $email, $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $dbpass = $row['password'];
            if ((function_exists('password_verify') && password_verify($password, $dbpass)) || $password === $dbpass) {
                // clear faculty session if any
                unset($_SESSION['faculty_id']);
                unset($_SESSION['faculty_name']);
                session_regenerate_id(true);
                $_SESSION['student_id'] = $row['id'];
                $_SESSION['student_name'] = $row['name'];
                // dashboard.php is one level up from this script
                header('Location: ../dashboard.php');
                exit();
            }
        }
    }
}

// fallback: redirect back to main login with error
header('Location: ../index.html?error=1');
exit();

?>
