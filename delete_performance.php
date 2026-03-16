<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM performance WHERE perf_id='$id'";

mysqli_query($conn,$sql);

header("Location:view_performance.php");
?>