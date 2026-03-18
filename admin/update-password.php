<?php include ('partials/menu.php'); ?>

        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="wrapper"></div>
                <h1>Update Password</h1>
                <br><br>

                <?php
                    if(isset($_GET['id']))
                    {
                        $id = $_GET['id'];
                    }

                    // Check if form is submitted
                    if(isset($_POST['submit']))
                    {
                        // Get form data
                        $id = $_POST['id'];
                        $current_password = md5($_POST['current_password']); // Hash the current password
                        $new_password = md5($_POST['new_password']); // Hash the new password
                        $confirm_password = md5($_POST['confirm_password']); // Hash the confirm password

                        // Validate that all fields are filled
                        if(empty($_POST['current_password']) || empty($_POST['new_password']) || empty($_POST['confirm_password']))
                        {
                            echo '<div class="error">All fields are required!</div>';
                        }
                        else
                        {
                            // Get the admin's current password from database
                            $sql = "SELECT password FROM tbl_admin WHERE id='$id'";
                            $res = mysqli_query($conn, $sql);

                            if($res == TRUE)
                            {
                                $count = mysqli_num_rows($res);

                                if($count == 1)
                                {
                                    $rows = mysqli_fetch_assoc($res);
                                    $db_password = $rows['password'];

                                    // Verify if the entered current password matches the database password
                                    if($current_password == $db_password)
                                    {
                                        // Check if new password and confirm password match
                                        if($new_password == $confirm_password)
                                        {
                                            // Update the password in database
                                            $update_sql = "UPDATE tbl_admin SET password='$new_password' WHERE id='$id'";
                                            $update_res = mysqli_query($conn, $update_sql);

                                            if($update_res == TRUE)
                                            {
                                                echo '<div class="success">Password Updated Successfully!</div>';
                                                // Redirect after 2 seconds
                                                echo '<script>setTimeout(function(){ window.location.href = "manage-admin.php"; }, 2000);</script>';
                                            }
                                            else
                                            {
                                                echo '<div class="error">Failed to update password. Please try again!</div>';
                                            }
                                        }
                                        else
                                        {
                                            echo '<div class="error">New Password and Confirm Password do not match!</div>';
                                        }
                                    }
                                    else
                                    {
                                        echo '<div class="error">Current Password is incorrect! You cannot change your password without entering the correct current password.</div>';
                                    }
                                }
                                else
                                {
                                    echo '<div class="error">Admin not found!</div>';
                                }
                            }
                            else
                            {
                                echo '<div class="error">Database error. Please try again!</div>';
                            }
                        }
                    }
                ?>

                <div class="form-container">
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="current_password">Current Password:</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="current_password" name="current_password" placeholder="Enter Current Password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('current_password')">👁️</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="new_password">New Password:</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="new_password" name="new_password" placeholder="Enter New Password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('new_password')">👁️</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password:</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm New Password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">👁️</button>
                            </div>
                        </div>

                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <button type="submit" name="submit" class="btn-primary">Change Password</button>
                    </form>
                </div>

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

<?php include ('partials/footer.php'); ?>
