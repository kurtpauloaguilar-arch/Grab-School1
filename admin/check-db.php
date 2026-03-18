<?php
include('../config/constants.php');

echo "<h2>Admin Database Check</h2>";

// Get all admins from database
$sql = "SELECT id, full_name, username, password FROM tbl_admin";
$res = mysqli_query($conn, $sql);

if($res == TRUE)
{
    $count = mysqli_num_rows($res);
    echo "<p>Total admins in database: <strong>$count</strong></p>";
    
    if($count > 0)
    {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Full Name</th><th>Username</th><th>Password Hash</th></tr>";
        
        while($rows = mysqli_fetch_assoc($res))
        {
            echo "<tr>";
            echo "<td>" . $rows['id'] . "</td>";
            echo "<td>" . $rows['full_name'] . "</td>";
            echo "<td>" . $rows['username'] . "</td>";
            echo "<td>" . $rows['password'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<br><br>";
        echo "<h3>Test Login</h3>";
        echo "<p>MD5 hash of 'admin123': <strong>" . md5('admin123') . "</strong></p>";
    }
    else
    {
        echo "<p style='color: red;'><strong>No admins found in database!</strong></p>";
    }
}
else
{
    echo "<p style='color: red;'><strong>Database error: " . mysqli_error($conn) . "</strong></p>";
}
?>
