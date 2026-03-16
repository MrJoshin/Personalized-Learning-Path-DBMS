<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM learningpreference WHERE pref_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $student = $_POST['student_id'];
    $pref = $_POST['preference'];

    $sql = "UPDATE learningpreference 
            SET student_id='$student', preference='$pref'
            WHERE pref_id='$id'";

    mysqli_query($conn,$sql);

    header("Location: view_preference.php");
}
?>

<link rel="stylesheet" href="style.css">

<h2>Edit Learning Preference</h2>

<form method="POST">

Preference ID:<br>
<input type="text" value="<?php echo $row['pref_id']; ?>" readonly><br><br>

Student ID:<br>
<input type="text" name="student_id" value="<?php echo $row['student_id']; ?>"><br><br>

Preference:<br>
<input type="text" name="preference" value="<?php echo $row['preference']; ?>"><br><br>

<input type="submit" name="update" value="Update Preference">

</form>