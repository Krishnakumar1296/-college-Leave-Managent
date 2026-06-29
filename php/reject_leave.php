<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['faculty_id'])) {
    header('Location: ../faculty_login.html');
    exit();
}

$id = intval($_GET['id'] ?? 0);
$faculty_id = $_SESSION['faculty_id'];

if($id <= 0){
    header('Location: faculty_dashboard.php');
    exit();
}

/* Student + Faculty Details */
$sql = "
SELECT
    la.student_id,
    f.name AS faculty_name
FROM leave_applications la
JOIN faculty f
ON f.id = ?
WHERE la.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii",$faculty_id,$id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$student_id = $row['student_id'];
$faculty_name = $row['faculty_name'] ?? 'Faculty';

/* Reject Leave */
$stmt2 = $conn->prepare("
UPDATE leave_applications
SET status='Rejected'
WHERE id=?
");

$stmt2->bind_param("i",$id);
$stmt2->execute();

/* Notification */
$message = "Your leave request has been REJECTED by ".$faculty_name;

$stmt3 = $conn->prepare("
INSERT INTO notifications(student_id,message)
VALUES(?,?)
");

$stmt3->bind_param("is",$student_id,$message);
$stmt3->execute();

header("Location: faculty_dashboard.php");
exit();
?>