<?php include('partials/menu.php'); ?>


<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <br /><br />

        <?php
            if(isset($_SESSION['add']))
            {
                if(strpos($_SESSION['add'], 'Successfully') !== false) {
                    echo "<div class='success'>".$_SESSION['add']."</div>";
                } else {
                    echo "<div class='error'>".$_SESSION['add']."</div>";
                }
                unset($_SESSION['add']);
            }
        ?>

        

        <div class="form-container">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter Your Full Name" required />
                </div>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Enter Your Username" required />
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter Your Password" required />
                </div>

                <input type="submit" name="submit" value="Add Admin" class="btn-primary" />
            </form>
        </div>

<?php include('partials/footer.php'); ?>



<?php
// Process the value from form and save it in database

// Check whether the submit button is clicked or not

if(isset($_POST['submit']))
{
    // Button clicked
    //echo "Button Clicked";
    

    //1. Get the Data from form
    $full_name = trim((string)$_POST['full_name']);
    $username = trim((string)$_POST['username']);
    $passwordPlain = (string)$_POST['password'];
    $password = md5($passwordPlain); // Password Encryption with MD5 (legacy)

    $full_name_esc = mysqli_real_escape_string($conn, $full_name);
    $username_esc = mysqli_real_escape_string($conn, $username);
    $password_esc = mysqli_real_escape_string($conn, $password);

    //2. SQL Query to save the data into database
    $sql = "INSERT INTO tbl_admin SET
        full_name='$full_name_esc',
        username='$username_esc',
        password='$password_esc'
    ";

    //3. Execute the Query and Save Data in Database
    $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

    //4. Check whether the (Query is Executed) data is inserted or not and display appropriate message;
    if($res==TRUE)
        {
            //Data Inserted
            //echo "Data Inserted";
            //Create a Session Variable to Display Message
            $_SESSION['add'] = "Admin Added Successfully";
            //Redirect Page to Manage Admin
            header("location:". SITEURL .'admin/manage-admin.php');
        }
        else
        {
            //Failed to Insert Data
            //echo "Failed to Insert Data";
            //Create a Session Variable to Display Message
            $_SESSION['add'] = "Failed to Add Admin";
            //Redirect Page to Manage Admin
            header("location:". SITEURL .'admin/add-admin.php');
           
        }
        }






    


?>
