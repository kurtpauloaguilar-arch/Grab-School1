<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>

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

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-container">
                <div class="form-group">
                    <label for="title">Title:</label>
                    <input type="text" id="title" name="title" placeholder="Enter Category Title" required />
                </div>

                <div class="form-group">
                    <label for="image">Image:</label>
                    <input type="file" id="image" name="image" accept="images/*" required />
                </div>

                <div class="form-group">
                    <label for="featured">Featured:</label>
                    <select id="featured" name="featured" required>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="active">Active:</label>
                    <select id="active" name="active" required>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>

                <input type="submit" name="submit" value="Add Category" class="btn-primary" />
            </div>
        </form>
    </div>
</div>

<?php include('partials/footer.php'); ?>

<?php
    if(isset($_POST['submit']))
    {
        $title = $_POST['title'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        // Upload image
        $image_name = "";
        if(isset($_FILES['image']['name']))
        {
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_name = $_FILES['image']['name']; // Use original or rename uniq
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            $image_name = "Category_" . time() . "." . $ext;
            $upload_path = "../images/category/";
            if(!is_dir($upload_path)) mkdir($upload_path, 0777, true);
            move_uploaded_file($image_tmp_name, $upload_path . $image_name);
        }

        $sql = "INSERT INTO tbl_category SET
            title = '$title',
            image_name = '$image_name',
            featured = '$featured',
            active = '$active'
        ";

        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        if($res == TRUE)
        {
            $_SESSION['add'] = "Category Added Successfully";
            header("location: manage-category.php");
        }
        else
        {
            $_SESSION['add'] = "Failed to Add Category";
            header("location: add-category.php");
        }
    }
?>

