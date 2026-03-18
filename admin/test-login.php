<?php
include('../config/constants.php');

echo "<h2>Login Test</h2>";

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password_md5 = md5($password);
    
    echo "<p><strong>Username entered:</strong> $username</p>";
    echo "<p><strong>Password entered:</strong> $password</p>";
    echo "<p><strong>MD5 hash of password:</strong> $password_md5</p>";
    
    // Query to check if admin exists
    $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password_md5'";
    echo "<p><strong>SQL Query:</strong> $sql</p>";
    
    $res = mysqli_query($conn, $sql);
    
    if($res == TRUE)
    {
        $count = mysqli_num_rows($res);
        echo "<p><strong>Rows found:</strong> $count</p>";
        
        if($count == 1)
        {
            $rows = mysqli_fetch_assoc($res);
            echo "<p style='color: green;'><strong>✓ Login Successful!</strong></p>";
            echo "<p>Admin ID: " . $rows['id'] . "</p>";
            echo "<p>Full Name: " . $rows['full_name'] . "</p>";
        }
        else
        {
            echo "<p style='color: red;'><strong>��� Invalid Username or Password!</strong></p>";
        }
    }
    else
    {
        echo "<p style='color: red;'><strong>✗ Database error: " . mysqli_error($conn) . "</strong></p>";
    }
}
?>

<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" value="pau" required>
    <br><br>
    
    <label>Password:</label>
    <input type="password" name="password" value="admin123" required>
    <br><br>
    
    <button type="submit" name="submit">Test Login</button>
</form>
