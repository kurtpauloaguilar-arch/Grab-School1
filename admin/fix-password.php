<?php
include('../config/constants.php');

echo "<h2>Password Reset and Fix</h2>";

// The correct MD5 hash for 'admin123'
$correct_hash = '0192023a7bbd73250516f069df18b500';

// Update all admin passwords to this exact hash
$sql = "UPDATE tbl_admin SET password = '$correct_hash'";
$res = mysqli_query($conn, $sql);

if($res == TRUE)
{
    echo "<p style='color: green;'><strong>✓ All passwords have been reset!</strong></p>";
    echo "<p>All admins can now login with password: <strong>admin123</strong></p>";
    
    // Verify the update
    $verify_sql = "SELECT id, username, password FROM tbl_admin LIMIT 1";
    $verify_res = mysqli_query($conn, $verify_sql);
    $row = mysqli_fetch_assoc($verify_res);
    
    echo "<p><strong>Verification:</strong></p>";
    echo "<p>Sample admin username: " . $row['username'] . "</p>";
    echo "<p>Sample admin password hash: " . $row['password'] . "</p>";
    echo "<p>Expected hash: " . $correct_hash . "</p>";
    
    if($row['password'] === $correct_hash)
    {
        echo "<p style='color: green;'><strong>✓ Hashes match! You can now login.</strong></p>";
    }
    else
    {
        echo "<p style='color: red;'><strong>✗ Hashes do not match. There may be extra characters.</strong></p>";
    }
    
    echo "<br><br>";
    echo '<a href="login.php" style="padding: 10px 20px; background: green; color: white; text-decoration: none; border-radius: 5px;">Go to Login Page</a>';
}
else
{
    echo "<p style='color: red;'><strong>✗ Error: " . mysqli_error($conn) . "</strong></p>";
}
?>
