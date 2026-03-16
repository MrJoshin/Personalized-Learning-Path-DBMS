<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM recommendation WHERE rec_id='$id'";

mysqli_query($conn,$sql);

header("Location:view_recommendation.php");
?>