<?php
include 'db.php';

if(isset($_POST['add']))
{
$pref_id=$_POST['pref_id'];
$student_id=$_POST['student_id'];
$preference=$_POST['preference'];

$sql="INSERT INTO learningpreference VALUES('$pref_id','$student_id','$preference')";
mysqli_query($conn,$sql);

echo "Preference Added Successfully";
}
?>

<link rel="stylesheet" href="style.css">

<h2>Add Learning Preference</h2>

<form method="POST">

Preference ID:<br>
<input type="text" name="pref_id"><br><br>

Student ID:<br>
<input type="text" name="student_id"><br><br>

Preference:<br>
<input type="text" name="preference"><br><br>

<input type="submit" name="add" value="Add Preference">

</form>