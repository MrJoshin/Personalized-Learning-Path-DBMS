<?php include 'db.php'; ?>

<!DOCTYPE html>

<html>
<head>
<title>View Courses</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Course List</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Credits</th>
<th>Difficulty</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM course");

while($row=$result->fetch_assoc()){

echo "<tr>
<td>".$row['course_id']."</td>
<td>".$row['name']."</td>
<td>".$row['credits']."</td>
<td>".$row['difficulty']."</td>
<td>
<a href='delete_course.php?id=".$row['course_id']."'>Delete</a> |
<a href='edit_course.php?id=".$row['course_id']."'>Edit</a>
</td>
</tr>";

}
?>

</table>

</body>
</html>
