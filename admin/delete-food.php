<?php
include('../config/constants.php');

$id = $_GET['id'];
$sql = "DELETE FROM tbl_food WHERE id=$id";
$res = mysqli_query($conn, $sql);

if($res==TRUE)
{
    $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully</div>";
    header('location:'.SITEURL.'admin/manage-food.php');
}
else
{
    $_SESSION['delete'] = "<div class='error'>Failed to Delete Food</div>";
    header('location:'.SITEURL.'admin/manage-food.php');
}
?>

