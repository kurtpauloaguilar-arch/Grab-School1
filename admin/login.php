<?php include('../config/constants.php'); ?>

<!DOCTYPE html>
<html>
    <head>
        <title>Food Order Admin - Login</title>
        <link rel="stylesheet" href="../css/admin.css">
    </head>

    <body>
        <!-- Login Section Starts -->
        <div class="login-page">
            <div class="login-container">
                <div class="login-header">
                    <h1>Admin Login</h1>
                    <p>Food Order Management System</p>
                </div>

                <?php
                    // Check if form is submitted
                    if(isset($_POST['submit']))
                    {
                        // Get form data
                        $username = trim((string)$_POST['username']);
                        $passwordPlain = (string)$_POST['password'];
                        $password = md5($passwordPlain); // Hash the password

                        // Validate that all fields are filled
                        if(empty($username) || empty($_POST['password']))
                        {
                            echo '<div class="error">Username and Password are required!</div>';
                        }
                        else
                        {
                            // Query to check if admin exists
                            $usernameEsc = mysqli_real_escape_string($conn, $username);
                            $passwordEsc = mysqli_real_escape_string($conn, $password);
                            $sql = "SELECT * FROM tbl_admin WHERE TRIM(username)='$usernameEsc' AND password='$passwordEsc' LIMIT 1";
                            $res = mysqli_query($conn, $sql);

                            if($res == TRUE)
                            {
                                $count = mysqli_num_rows($res);

                                if($count == 1)
                                {
                                    // Admin found, set session and redirect
                                    $rows = mysqli_fetch_assoc($res);
                                    $_SESSION['admin_id'] = $rows['id'];
                                    $_SESSION['admin_username'] = $rows['username'];
                                    $_SESSION['admin_name'] = $rows['full_name'];
                                    $_SESSION['admin_logged_in'] = TRUE;

                                    echo '<div class="success">Login Successful! Redirecting...</div>';
                                    echo '<script>setTimeout(function(){ window.location.href = "index.php"; }, 1500);</script>';
                                }
                                else
                                {
                                    echo '<div class="error">Invalid Username or Password!</div>';
                                }
                            }
                            else
                            {
                                    echo '<div class="error">Database error: '.htmlspecialchars(mysqli_error($conn)).'</div>';
                            }
                        }
                    }
                ?>

                <div class="login-form-container">
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username" placeholder="Enter your username" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password:</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">👁️</button>
                            </div>
                        </div>

                        <button type="submit" name="submit" class="btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Login Section Ends -->

        <script>
            function togglePassword(fieldId) {
                const field = document.getElementById(fieldId);
                const button = event.target;
                
                if (field.type === 'password') {
                    field.type = 'text';
                    button.textContent = '🙈';
                } else {
                    field.type = 'password';
                    button.textContent = '👁️';
                }
            }
        </script>
    </body>
</html>
