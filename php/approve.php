<?php

include 'db_connect.php';

$id = $_GET['id'];

$conn->query("UPDATE leave_applications
SET status='Approved'
WHERE id='$id'");

echo "Leave Approved Successfully";
?>