<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM learningpreference WHERE pref_id='$id'";

mysqli_query($conn,$sql);

header("Location: view_preference.php");
?>