<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM performance WHERE perf_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $student_id=$_POST['student_id'];
    $course_id=$_POST['course_id'];
    $grade=$_POST['grade'];

    $update="UPDATE performance 
             SET student_id='$student_id',
                 course_id='$course_id',
                 grade='$grade'
             WHERE perf_id='$id'";

    mysqli_query($conn,$update);

    header("Location:view_performance.php");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Edit Performance</h2>

<form method="POST">

Student ID:<br>
<input type="text" name="student_id" value="<?php echo $row['student_id']; ?>"><br><br>

Course ID:<br>
<input type="text" name="course_id" value="<?php echo $row['course_id']; ?>"><br><br>

Grade:<br>
<input type="text" name="grade" value="<?php echo $row['grade']; ?>"><br><br>

<input type="submit" name="update" value="Update Performance">

</form>