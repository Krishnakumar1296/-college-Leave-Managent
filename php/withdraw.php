<?php
session_start();
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: ../leave_history.php');
    exit();
}

if(!isset($_SESSION['student_id'])){
    header('Location: ../index.html');
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if($id <= 0){
    header('Location: ../leave_history.php');
    exit();
}

$student_id = intval($_SESSION['student_id']);

$stmt = $conn->prepare('SELECT student_id, status FROM leave_applications WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if(!$row = $res->fetch_assoc()){
    header('Location: ../leave_history.php');
    exit();
}

if(intval($row['student_id']) !== $student_id){
    header('Location: ../leave_history.php');
    exit();
}

$status = strtolower(trim($row['status']));
if($status !== '' && $status !== 'pending'){
    header('Location: ../leave_history.php');
    exit();
}

$u = $conn->prepare("UPDATE leave_applications SET status='Withdrawn' WHERE id = ?");
$u->bind_param('i', $id);
$u->execute();

header('Location: ../leave_history.php');
exit();
?>
