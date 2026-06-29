<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: index.html");
    exit();
}

$student_id = $_SESSION['student_id'];

$count_query = $conn->query("
    SELECT COUNT(*) AS total
    FROM notifications
    WHERE student_id = $student_id
");

$count_row = $count_query->fetch_assoc();
$notification_count = $count_row['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>
    Welcome <?php echo htmlspecialchars($_SESSION['student_name']); ?>
</h2>

<a href="php/view_notifications.php">
    🔔 Notifications (<?php echo $notification_count; ?>)
</a>

<br><br>

<a href="php/apply_leave.php">
    Apply Leave
</a>

<br><br>

<a href="leave_history.php">
    Leave History
</a>

<br><br>

<a href="logout.php">
    Logout
</a>

</body>
</html>