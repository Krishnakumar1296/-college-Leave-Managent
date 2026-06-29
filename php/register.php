<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$department = trim($_POST['department'] ?? '');
$password = $_POST['password'] ?? '';

function registration_page($title, $message, $buttonHref, $buttonText, $secondary = false) {
    $buttonClass = $secondary ? 'profile-action-button secondary' : 'profile-action-button';
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>" . htmlspecialchars($title) . "</title><link rel='stylesheet' href='../css/styles.css'></head><body class='student-login-page'><main class='login-shell'><section class='login-card result-card'><div class='login-icon' aria-hidden='true'><svg viewBox='0 0 96 96'><path d='M18 34L48 20l30 14-30 14L18 34z' fill='#1d4ed8'/><path d='M31 44v14c0 7 8 13 17 13s17-6 17-13V44L48 52 31 44z' fill='#60a5fa'/><path d='M29 76h38' fill='none' stroke='#1e3a8a' stroke-width='6' stroke-linecap='round'/></svg></div><h1>" . htmlspecialchars($title) . "</h1><div class='login-title-rule' aria-hidden='true'></div><p class='result-message'>" . htmlspecialchars($message) . "</p><div class='dashboard-actions'><a class='" . $buttonClass . "' href='" . htmlspecialchars($buttonHref) . "'>" . htmlspecialchars($buttonText) . "</a></div></section></main></body></html>";
}

if ($name === '' || $email === '' || $department === '' || $password === '') {
    registration_page('Registration Error', 'Please fill in all required fields.', '../register.html', 'Back to Register', true);
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if ($stmt = $conn->prepare('INSERT INTO students(name, email, department, password) VALUES(?, ?, ?, ?)')) {
    $stmt->bind_param('ssss', $name, $email, $department, $hashedPassword);

    if ($stmt->execute()) {
        registration_page('Registration Successful', 'Your student account has been created.', '../index.html', 'Login Now');
        exit();
    }
}

$err = $conn->error ?: 'Unable to create account.';
registration_page('Registration Error', $err, '../register.html', 'Back to Register', true);
?>
