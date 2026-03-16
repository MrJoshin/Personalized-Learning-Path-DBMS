<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<h2>Student List</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Department</th>
<th>Email</th>
<th>Year</th>
<th>Action</th>
</tr>

<?php
$sql = "SELECT * FROM `student`";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query error: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['student_id']."</td>
<td>".$row['name']."</td>
<td>".$row['department']."</td>
<td>".$row['email']."</td>
<td>".$row['year']."</td>
<td>
<a href='delete_student.php?id=".$row['student_id']."'>Delete</a> |
<a href='edit_student.php?id=".$row['student_id']."'>Edit</a>
</td>
</tr>";
}
?>

</table>