
<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: ../index.html");
    exit();
}

$student_id = $_SESSION['student_id'];

/* Mark all notifications as read */
$stmt = $conn->prepare('UPDATE notifications SET is_read = 1 WHERE student_id = ?');
$stmt->bind_param('i', $student_id);
$stmt->execute();

/* Fetch notifications */
$stmt = $conn->prepare('SELECT id, message, created_at FROM notifications WHERE student_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Notifications</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="profile-dashboard-page">

<div class="container">
    <div class="section-heading">
        <svg viewBox="0 0 24 24" aria-hidden="true" style="width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:2;">
            <path d="M12 22a2.5 2.5 0 002.4-1.8H9.6A2.5 2.5 0 0012 22z" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M18 16H6c1-1 2-2.7 2-6a4 4 0 118 0c0 3.3 1 5 2 6z" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <div>
            <h1>My Notifications</h1>
        </div>
    </div>

    <table class="app-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Message</th>
                <th>Date & Time</th>
            </tr>
        </thead>
        <tbody>

        <?php
        while($row = $result->fetch_assoc())
        {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['message']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
        <?php
        }
        ?>
    </tbody>
    </table>

    <div class="dashboard-actions" style="margin-top:24px;">
        <a class="profile-action-button secondary" href="../dashboard.php">
            <svg viewBox="0 0 24 24" aria-hidden="true" style="width:18px;height:18px;">
                <path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>