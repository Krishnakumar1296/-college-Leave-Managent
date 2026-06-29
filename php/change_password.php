<?php
include 'db_connect.php';

$role = $_POST['role'] ?? 'student';
$email = $_POST['email'] ?? '';
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate new passwords match
if ($new_password !== $confirm_password) {
    header("Location: ../change_password.html?error=2");
    exit();
}

if ($role === 'student') {
    // Get student record
    $stmt = $conn->prepare("SELECT id, password FROM students WHERE email = ? OR student_id = ?");
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row || !password_verify($current_password, $row['password'])) {
        header("Location: ../change_password.html?error=1");
        exit();
    }

    // Update password
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $update_stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
    $update_stmt->bind_param("si", $hashed, $row['id']);
    $update_stmt->execute();
} else {
    // Get faculty record
    $stmt = $conn->prepare("SELECT id, password FROM faculty WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row || !password_verify($current_password, $row['password'])) {
        header("Location: ../change_password.html?error=1");
        exit();
    }

    // Update password
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $update_stmt = $conn->prepare("UPDATE faculty SET password = ? WHERE id = ?");
    $update_stmt->bind_param("si", $hashed, $row['id']);
    $update_stmt->execute();
}

header("Location: ../change_password.html?success=1");
exit();
?>
