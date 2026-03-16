<?php
include 'db.php';

$id=$_GET['id'];

$sql="DELETE FROM feedback WHERE feedback_id='$id'";

mysqli_query($conn,$sql);

header("Location: view_feedback.php");
?>