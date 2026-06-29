
<?php
session_start();
include 'php/db_connect.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: index.html");
    exit();
}

$student_id = $_SESSION['student_id'];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0)
{
    header("Location: leave_history.php");
    exit();
}

/* Leave status update */
$stmt = $conn->prepare("
UPDATE leave_applications
SET status = 'Withdrawn'
WHERE id = ?
AND student_id = ?
AND status = 'Pending'
");

$stmt->bind_param(
    "ii",
    $id,
    $student_id
);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: leave_history.php");
exit();
?>