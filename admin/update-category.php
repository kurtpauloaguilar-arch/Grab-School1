<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>

        <?php
            $id = $_GET['id'];
            $sql = "SELECT * FROM tbl_category WHERE id = $id";
            $res = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($res);
            $title = $row['title'];
            $image_name = $row['image_name'];
            $featured = $row['featured'];
            $active = $row['active'];
        ?>

        <div class="form-container">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo $title; ?>" required />
                </div>

                <div class="form-group">
                    <label for="image">Current Image:</label>
                    <img src="../images/category/<?php echo $image_name; ?>" width="100" />
                    <input type="file" name="image" accept="images/*" />
                </div>

                <div class="form-group">
                    <label for="featured">Featured:</label>
                    <select id="featured" name="featured" required>
                        <option <?php echo $featured=='Yes' ? 'selected' : ''; ?> value="Yes">Yes</option>
                        <option <?php echo $featured=='No' ? 'selected' : ''; ?> value="No">No</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="active">Active:</label>
                    <select id="active" name="active" required>
                        <option <?php echo $active=='Yes' ? 'selected' : ''; ?> value="Yes">Yes</option>
                        <option <?php echo $active=='No' ? 'selected' : ''; ?> value="No">No</option>
                    </select>
                </div>

                <input type="hidden" name="id" value="<?php echo $id; ?>" />
                <input type="submit" name="submit" value="Update Category" class="btn-primary" />
            </form>
        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>

<?php
    if(isset($_POST['submit']))
    {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        $sql2 = "UPDATE tbl_category SET title='$title', featured='$featured', active='$active' WHERE id='$id'";
        mysqli_query($conn, $sql2);

        // Update image if new
        if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "")
        {
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_name = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            $new_image_name = "Category_" . time() . "." . $ext;
            $upload_path = "../images/category/";
            move_uploaded_file($image_tmp_name, $upload_path . $new_image_name);

            // Update DB
            $sql3 = "UPDATE tbl_category SET image_name = '$new_image_name' WHERE id='$id'";
            mysqli_query($conn, $sql3);
        }

        $_SESSION['update'] = "Category Updated Successfully";
        header("location: manage-category.php");
    }
?>

