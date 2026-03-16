<?php include 'db.php'; ?>

<!DOCTYPE html>

<html>
<head>
<title>Add Course</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Add Course</h2>

<form method="POST">

Course ID:<br> <input type="text" name="cid"><br><br>

Course Name:<br> <input type="text" name="name"><br><br>

Credits:<br> <input type="text" name="credits"><br><br>

Difficulty Level:<br> <input type="text" name="level"><br><br>

<input type="submit" name="save" value="Add Course">

</form>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO Course VALUES('$_POST[cid]','$_POST[name]','$_POST[credits]','$_POST[level]')");
echo "<h3>Course Added Successfully</h3>";
}
?>

</body>
</html>
