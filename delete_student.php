<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM Student WHERE student_id='$id'");

header("Location:view_students.php");
?>
