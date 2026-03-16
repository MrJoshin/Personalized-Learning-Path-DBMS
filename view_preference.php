<?php
include 'db.php';
?>

<link rel="stylesheet" href="style.css">

<h2>Learning Preference List</h2>

<table border="1" cellpadding="10">

<tr>
<th>Preference ID</th>
<th>Student ID</th>
<th>Preference</th>
<th>Action</th>
</tr>

<?php

$sql = "SELECT * FROM learningpreference";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['pref_id']."</td>

<td>".$row['student_id']."</td>

<td>".$row['preference']."</td>

<td>
<a href='delete_preference.php?id=".$row['pref_id']."'>Delete</a> |
<a href='edit_preference.php?id=".$row['pref_id']."'>Edit</a>
</td>

</tr>";

}

?>

</table>