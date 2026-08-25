<?php
include("connection.php");
error_reporting(0);
$id2=$_GET['delid'];
$ssql="SELECT * FROM `form1` WHERE `id`='$id2'";
$run=mysqli_query($conn,$ssql);
$fet=mysqli_fetch_assoc($run);
$pic=unserialize($fet['image']);
foreach($pic as $pix)
{
    unlink('./img/'.$pix);
}



$query = "DELETE FROM `form1` WHERE `id` = '$id2'";
$data = mysqli_query($conn, $query);

if ($data) {
    header('Location: ./table.php');
    exit(); // It's a good practice to call exit() after a redirect
} else {
    echo "Error deleting record: " . mysqli_error($conn);
    header('Location: ./table.php');
    exit(); // Redirect even if the delete fails
}

?>