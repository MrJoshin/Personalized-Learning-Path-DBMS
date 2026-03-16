<?php
include 'db.php';

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM faculty WHERE faculty_id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: view_faculty.php");
        exit();
    }
    else
    {
        echo "Error deleting faculty: " . mysqli_error($conn);
    }
}
?>