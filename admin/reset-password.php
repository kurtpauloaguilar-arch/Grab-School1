<?php
include('../config/constants.php');

// This script will reset all admin passwords to a default value
// After running this, you can login and change your password

// Default password: admin123
$default_password = md5('admin123');

$sql = "UPDATE tbl_admin SET password = '$default_password'";
$res = mysqli_query($conn, $sql);

if($res == TRUE)
{
    echo "All admin passwords have been reset to: <strong>admin123</strong>";
    echo "<br><br>";
    echo "You can now login with username: <strong>admin</strong> and password: <strong>admin123</strong>";
    echo "<br><br>";
    echo '<a href="login.php">Go to Login Page</a>';
}
else 
{
    echo "Error resetting passwords: " . mysqli_error($conn);
}
?>
