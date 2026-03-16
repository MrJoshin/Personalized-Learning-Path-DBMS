<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">
<h2>Add Recommendation</h2>

<form method="POST">

Recommendation ID:<br> <input type="text" name="rid"><br><br>

Student ID:<br> <input type="text" name="sid"><br><br>

Suggested Course:<br> <input type="text" name="course"><br><br>

Suggested Resource:<br> <input type="text" name="resource"><br><br>

<input type="submit" name="save" value="Add Recommendation">

</form>

<?php
if(isset($_POST['save'])){
$conn->query("INSERT INTO Recommendation VALUES('$_POST[rid]','$_POST[sid]','$_POST[course]','$_POST[resource]')");
echo "<h3>Recommendation Added Successfully!</h3>";
}
?>
