<html>

<head>
<title>Delete Course</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<?php
include 'db.php';

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM course WHERE course_id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: view_courses.php");
        exit();
    }
    else
    {
        echo "Error deleting course: " . mysqli_error($conn);
    }
}
?>

</div>

</body>
</html>