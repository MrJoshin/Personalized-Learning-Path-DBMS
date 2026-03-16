<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM faculty WHERE faculty_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$name = $_POST['name'];
$dept = $_POST['department'];
$email = $_POST['email'];

$sql = "UPDATE faculty SET
name='$name',
department='$dept',
email='$email'
WHERE faculty_id='$id'";

mysqli_query($conn,$sql);

header("Location:view_faculty.php");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Edit Faculty</h2>

<form method="POST">

Name<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Department<br>
<input type="text" name="department" value="<?php echo $row['department']; ?>"><br><br>

Email<br>
<input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

<input type="submit" name="update" value="Update Faculty">

</form>