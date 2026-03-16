<?php include 'db.php'; ?>

<!DOCTYPE html>

<html>
<head>
<title>View Faculty</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Faculty List</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Department</th>
<th>Action</th>
</tr>

<?php

$result=$conn->query("SELECT * FROM faculty");

while($row=$result->fetch_assoc()){

echo "<tr>
<td>$row[faculty_id]</td>
<td>$row[name]</td>
<td>$row[department]</td>
<td>
<a href='delete_faculty.php?id=$row[faculty_id]'>Delete</a> |
<a href='edit_faculty.php?id=$row[faculty_id]'>Edit</a>
</td>
</tr>";

}

?>

</table>

</body>
</html>
