<?php
include 'db.php';

$sql="SELECT * FROM feedback";
$result=mysqli_query($conn,$sql);
?>

<link rel="stylesheet" href="style.css">

<h2>Faculty Feedback</h2>

<table border="1" cellpadding="10">

<tr>
<th>Feedback ID</th>
<th>Student ID</th>
<th>Message</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['feedback_id']; ?></td>
<td><?php echo $row['student_id']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
<a href="delete_feedback.php?id=<?php echo $row['feedback_id']; ?>">Delete</a>
</td>

</tr>

<?php
}
?>

</table>