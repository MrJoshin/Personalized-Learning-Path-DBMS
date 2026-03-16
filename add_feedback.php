<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(isset($_POST['add']))
{
$feedback_id = $_POST['feedback_id'];
$student_id = $_POST['student_id'];
$message = $_POST['message'];

$sql = "INSERT INTO feedback (feedback_id, student_id, message)
VALUES ('$feedback_id','$student_id','$message')";

if(mysqli_query($conn,$sql))
{
echo "<h3 style='color:green'>Feedback Added Successfully</h3>";
}
else
{
echo "Error: ".mysqli_error($conn);
}
}
?>

<link rel="stylesheet" href="style.css">

<h2>Add Faculty Feedback</h2>

<form method="POST">

Feedback ID:<br>
<input type="text" name="feedback_id"><br><br>

Student ID:<br>
<input type="text" name="student_id"><br><br>

Message:<br>
<input type="text" name="message"><br><br>

<input type="submit" name="add" value="Add Feedback">

</form>