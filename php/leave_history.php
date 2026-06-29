
<?php
session_start();
include 'php/db_connect.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: index.html");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "
SELECT
    l.*,
    f.name AS faculty_name
FROM leave_applications l
LEFT JOIN faculty f
ON l.faculty_id = f.id
WHERE l.student_id = ?
ORDER BY l.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Leave History</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f5f7fb;
    margin:0;
}

.container{
    width:95%;
    max-width:1200px;
    margin:30px auto;
}

h2{
    text-align:center;
    color:#0b5ee8;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    margin-top:20px;
}

th{
    background:#0b5ee8;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

.badge{
    padding:6px 12px;
    border-radius:20px;
    color:white;
    font-size:14px;
}

.pending{
    background:orange;
}

.approved{
    background:green;
}

.rejected{
    background:red;
}

.withdrawn{
    background:gray;
}

.cancel-btn{
    background:red;
    color:white;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#0b5ee8;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

<h2>My Leave History</h2>

<table>

<tr>
    <th>ID</th>
    <th>Faculty</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td>
        <?php echo htmlspecialchars($row['faculty_name']); ?>
    </td>

    <td><?php echo $row['from_date']; ?></td>

    <td><?php echo $row['to_date']; ?></td>

    <td><?php echo htmlspecialchars($row['reason']); ?></td>

    <td>

        <?php

        if($row['status']=="Pending")
        {
            echo "<span class='badge pending'>Pending</span>";
        }
        elseif($row['status']=="Approved")
        {
            echo "<span class='badge approved'>Approved</span>";
        }
        elseif($row['status']=="Rejected")
        {
            echo "<span class='badge rejected'>Rejected</span>";
        }
        elseif($row['status']=="Withdrawn")
        {
            echo "<span class='badge withdrawn'>Withdrawn</span>";
        }

        ?>

    </td>

    <td>

        <?php if($row['status']=="Pending") { ?>

            <a class="cancel-btn"
               href="cancel_leave.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure you want to cancel this leave request?');">

               Cancel

            </a>

        <?php } else { ?>

            -

        <?php } ?>

    </td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="back-btn">
    Back to Dashboard
</a>

</div>

</body>
</html>
