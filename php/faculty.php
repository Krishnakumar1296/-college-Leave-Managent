<?php

include 'db_connect.php';

$result = $conn->query("SELECT * FROM leave_applications");

echo "<h2>Faculty Leave Approval</h2>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>
<th>ID</th>
<th>Student ID</th>
<th>From</th>
<th>To</th>
<th>Reason</th>
<th>Status</th>
<th>Action</th>
</tr>";

while($row = $result->fetch_assoc())
{
    echo "<tr>";

    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['student_id']."</td>";
    echo "<td>".$row['from_date']."</td>";
    echo "<td>".$row['to_date']."</td>";
    echo "<td>".$row['reason']."</td>";
    echo "<td>".$row['status']."</td>";

    echo "<td>
    <a href='approve.php?id=".$row['id']."'>Approve</a> |
    <a href='reject.php?id=".$row['id']."'>Reject</a>
    </td>";

    echo "</tr>";
}

echo "</table>";

?>