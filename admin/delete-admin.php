<?php

//include constants.php file here
include('../config/constants.php');


$id = $_GET['id'];
$sql = "DELETE FROM tbl_admin WHERE id=$id";
$res = mysqli_query($conn, $sql);

//Execute the Query 

$res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

//check
              if($res==TRUE)
{
              //Query Executed Successfully and Admin Deleted
              //echo "Admin Deleted";
              //Create a Session Variable to Display Message
              $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully</div>";
              //Redirect to Manage Admin Page
              header('location:'.SITEURL.'admin/manage-admin.php');
}
              else
{
    //Failed to Delete Admin
    //echo "Failed to Delete Admin";
    //Create a Session Variable to Display Message
    $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin. Try Again Later.</div>";
    //Redirect to Manage Admin Page
    header('location:'.SITEURL.'admin/manage-admin.php');
}

//3. Redirect to Manage Admin Page with Message (success/error)

?>