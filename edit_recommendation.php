<?php
include 'db.php';

$id=$_GET['id'];

$sql="SELECT * FROM recommendation WHERE rec_id='$id'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$student_id=$_POST['student_id'];
$course_id=$_POST['course_id'];
$reason=$_POST['reason'];

$update="UPDATE recommendation 
SET student_id='$student_id',
course_id='$course_id',
reason='$reason'
WHERE rec_id='$id'";

mysqli_query($conn,$update);

header("Location:view_recommendation.php");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Edit Recommendation</h2>

<form method="POST">

Student ID:<br>
<input type="text" name="student_id" value="<?php echo $row['student_id']; ?>"><br><br>

Course ID:<br>
<input type="text" name="course_id" value="<?php echo $row['course_id']; ?>"><br><br>

Reason:<br>
<input type="text" name="reason" value="<?php echo $row['reason']; ?>"><br><br>

<input type="submit" name="update" value="Update Recommendation">

</form>