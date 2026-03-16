<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM Student WHERE student_id='$id'");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
$conn->query("UPDATE Student SET
name='$_POST[name]',
department='$_POST[dept]',
email='$_POST[email]',
year='$_POST[year]'
WHERE student_id='$id'");

header("Location:view_students.php");
}
?>

<h2>Edit Student</h2>
<link rel="stylesheet" href="style.css">
<form method="POST">

Name:<br> <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Department:<br> <input type="text" name="dept" value="<?php echo $row['department']; ?>"><br><br>

Email:<br> <input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

Year:<br> <input type="text" name="year" value="<?php echo $row['year']; ?>"><br><br>

<input type="submit" name="update" value="Update Student">

</form>
