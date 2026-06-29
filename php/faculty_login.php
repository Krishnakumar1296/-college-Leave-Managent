<?php
session_start();

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../faculty_login.html');
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    header('Location: ../faculty_login.html');
    exit();
}

if ($stmt = $conn->prepare('SELECT id, name, password FROM faculty WHERE email = ?')) {
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $dbpass = $row['password'];
        // support hashed or plain passwords
        if ((function_exists('password_verify') && password_verify($password, $dbpass)) || $password === $dbpass) {
            $_SESSION['faculty_id'] = $row['id'];
            $_SESSION['faculty_name'] = $row['name'];
            header('Location: faculty_dashboard.php');
            exit();
        }
    }
}

header('Location: ../faculty_login.html?error=1');
exit();

?>
