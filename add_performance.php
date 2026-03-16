<?php
include 'db.php';

if(isset($_POST['add']))
{
    $perf_id = $_POST['perf_id'];
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $grade = $_POST['grade'];

    $sql = "INSERT INTO performance(perf_id,student_id,course_id,grade)
            VALUES('$perf_id','$student_id','$course_id','$grade')";

    if(mysqli_query($conn,$sql))
    {
        echo "<p style='color:green;'>Performance Added Successfully!</p>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2>Add Performance</h2>

<form method="POST">

Performance ID:<br>
<input type="text" name="perf_id"><br><br>

Student ID:<br>
<input type="text" name="student_id"><br><br>

Course ID:<br>
<input type="text" name="course_id"><br><br>

Grade:<br>
<input type="text" name="grade"><br><br>

<input type="submit" name="add" value="Add Performance">

</form>