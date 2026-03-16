<?php
include 'db.php';

$sql="SELECT * FROM recommendation";
$result=mysqli_query($conn,$sql);
?>

<link rel="stylesheet" href="style.css">

<h2>Recommendations</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Student ID</th>
<th>Course ID</th>
<th>Reason</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['rec_id']; ?></td>
<td><?php echo $row['student_id']; ?></td>
<td><?php echo $row['course_id']; ?></td>
<td><?php echo $row['reason']; ?></td>

<td>
<a href="delete_recommendation.php?id=<?php echo $row['rec_id']; ?>">Delete</a> |
<a href="edit_recommendation.php?id=<?php echo $row['rec_id']; ?>">Edit</a>
</td>

</tr>

<?php
}
?>

</table>