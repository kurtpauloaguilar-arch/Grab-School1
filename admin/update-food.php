<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>

        <br><br>

        <?php
            $id = $_GET['id'];
            $sql = "SELECT * FROM tbl_food WHERE id = $id";
            $res = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($res);
            $title = $row['title'];
            $description = $row['description'];
            $price = $row['price'];
            $image_name = $row['image_name'];
            $category_id = $row['category_id'];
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
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="4"><?php echo $description; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" step="0.01" id="price" name="price" value="<?php echo $price; ?>" required />
                </div>

                <div class="form-group">
                    <label for="image">Current Image:</label>
                    <img src="../images/food/<?php echo $image_name; ?>" width="100" />
                    <input type="file" name="image" accept="images/*" />
                </div>

                <div class="form-group">
                    <label for="category_id">Category:</label>
                    <select id="category_id" name="category_id" required>
                        <?php
                        $sql_cat = "SELECT * FROM tbl_category WHERE active='Yes'";
                        $res_cat = mysqli_query($conn, $sql_cat);
                        while($row_cat = mysqli_fetch_assoc($res_cat))
                        {
                            $selected = $row_cat['id'] == $category_id ? 'selected' : '';
                            echo "<option $selected value='{$row_cat['id']}'>{$row_cat['title']}</option>";
                        }
                        ?>
                    </select>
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
                <input type="submit" name="submit" value="Update Food" class="btn-primary" />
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
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        $sql2 = "UPDATE tbl_food SET 
            title = '$title',
            description = '$description',
            price = '$price',
            category_id = '$category_id',
            featured = '$featured',
            active = '$active'
            WHERE id = '$id'
        ";
        mysqli_query($conn, $sql2);

        // Update image if new
        if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "")
        {
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_name = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            $new_image_name = "Food_" . time() . "." . $ext;
            $upload_path = "../images/food/";
            move_uploaded_file($image_tmp_name, $upload_path . $new_image_name);

            // Update DB
            $sql3 = "UPDATE tbl_food SET image_name = '$new_image_name' WHERE id='$id'";
            mysqli_query($conn, $sql3);
        }

        $_SESSION['update'] = "Food Updated Successfully";
        header("location: manage-food.php");
    }
?>

