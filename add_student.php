<?php include 'db.php'; ?>

<!DOCTYPE html>
<link rel="stylesheet" href="style.css">
<html>
<body>

<h2>Add Student</h2>

<form method="POST">

Student ID:<br>
<input type="text" name="id"><br><br>

Name:<br>
<input type="text" name="name"><br><br>

Department:<br>
<input type="text" name="dept"><br><br>

Email:<br>
<input type="text" name="email"><br><br>

Year:<br>
<input type="text" name="year"><br><br>

<input type="submit" name="save" value="Add Student">

</form>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO Student VALUES('$_POST[id]','$_POST[name]','$_POST[dept]','$_POST[email]','$_POST[year]')");
echo "<h3>Student Added Successfully!</h3>";
}
?>

</body>
</html>