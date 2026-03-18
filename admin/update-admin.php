<?php include('partials/menu.php'); ?>
      
<div class="main-content">
    <div class="wrapper">
        <h1>Update Admin</h1>
        
        <br><br>

        <?php
            $id = $_GET['id'];
            $sql = "SELECT * FROM tbl_admin WHERE id=$id";
            $res = mysqli_query($conn, $sql);
            if($res == TRUE)
            {
                $count = mysqli_num_rows($res);
                if($count == 1)
                {
                    $rows = mysqli_fetch_assoc($res);
                    $full_name = $rows['full_name'];
                    $username = $rows['username'];
                }
                else
                {
                    header('location:'.SITEURL.'admin/manage-admin.php');
                }
            }
        ?>

        <div class="form-container">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo $full_name; ?>" required />
                </div>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo $username; ?>" required />
                </div>

                <input type="hidden" name="id" value="<?php echo $id; ?>" />
                <input type="submit" name="submit" value="Update Admin" class="btn-primary" />
            </form>
        </div>

    </div>
</div>

<?php

     if(isset($_POST['submit']))
     {
         $id = $_POST['id'];
         $full_name = trim((string)$_POST['full_name']);
         $username = trim((string)$_POST['username']);

         $full_name_esc = mysqli_real_escape_string($conn, $full_name);
         $username_esc = mysqli_real_escape_string($conn, $username);

         $sql = "UPDATE tbl_admin SET
         full_name = '$full_name_esc',
         username = '$username_esc'
         WHERE id='$id'
         ";

         $res = mysqli_query($conn, $sql);

         if($res == TRUE)
         {
             $_SESSION['update'] = "<div class='success'>Admin Updated Successfully.</div>";
             header('location:'.SITEURL.'admin/manage-admin.php');
         }
         else
         {
             $_SESSION['update'] = "<div class='error'>Failed to Update Admin.</div>";
             header('location:'.SITEURL.'admin/manage-admin.php');
         }
     }

?>

<?php include('partials/footer.php'); ?>