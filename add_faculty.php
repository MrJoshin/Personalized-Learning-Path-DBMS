<?php
include 'db.php';

$message = "";

if(isset($_POST['add']))
{
    $id = $_POST['faculty_id'];
    $name = $_POST['name'];
    $dept = $_POST['department'];
    $email = $_POST['email'];

    $sql = "INSERT INTO faculty VALUES('$id','$name','$dept','$email')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Faculty added successfully!";
    }
    else
    {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2>Add Faculty</h2>

<?php
if($message != "")
{
    echo "<p style='color:green;font-weight:bold;'>$message</p>";
}
?>

<form method="POST">

Faculty ID:<br>
<input type="text" name="faculty_id"><br><br>

Name:<br>
<input type="text" name="name"><br><br>

Department:<br>
<input type="text" name="department"><br><br>

Email:<br>
<input type="text" name="email"><br><br>

<input type="submit" name="add" value="Add Faculty">

</form>