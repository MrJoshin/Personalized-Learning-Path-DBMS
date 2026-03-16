<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM course WHERE course_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(!$row)
{
    die("Course not found");
}

if(isset($_POST['update']))
{
    $name=$_POST['name'];
    $credits=$_POST['credits'];
    $difficulty=$_POST['difficulty'];

    $sql="UPDATE course SET
    name='$name',
    credits='$credits',
    difficulty='$difficulty'
    WHERE course_id='$id'";

    mysqli_query($conn,$sql);

    header("Location:view_courses.php");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Edit Course</h2>

<form method="POST">

Course Name:<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Credits:<br>
<input type="text" name="credits" value="<?php echo $row['credits']; ?>"><br><br>

Difficulty Level:<br>
<input type="text" name="difficulty" value="<?php echo $row['difficulty']; ?>"><br><br>

<input type="submit" name="update" value="Update Course">

</form>