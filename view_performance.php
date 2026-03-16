<?php
include 'db.php';

$sql = "SELECT * FROM performance";
$result = mysqli_query($conn,$sql);
?>

<link rel="stylesheet" href="style.css">

<h2>Performance Records</h2>

<table border="1">
<tr>
<th>Performance ID</th>
<th>Student ID</th>
<th>Course ID</th>
<th>Grade</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
<tr>

<td><?php echo $row['perf_id']; ?></td>
<td><?php echo $row['student_id']; ?></td>
<td><?php echo $row['course_id']; ?></td>
<td><?php echo $row['grade']; ?></td>

<td>
<a href="delete_performance.php?id=<?php echo $row['perf_id']; ?>">Delete</a> |
<a href="edit_performance.php?id=<?php echo $row['perf_id']; ?>">Edit</a>
</td>

</tr>
<?php
}
?>

</table>