<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>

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
                    <input type="text" id="title" name="title" placeholder="Enter Food Title" required />
                </div>

                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" step="0.01" id="price" name="price" placeholder="0.00" required />
                </div>

                <div class="form-group">
                    <label for="image">Image:</label>
                    <input type="file" id="image" name="image" accept="images/*" required />
                </div>

                <div class="form-group">
                    <label for="category_id">Category:</label>
                    <select id="category_id" name="category_id" required>
                        <?php
                        $sql_cat = "SELECT * FROM tbl_category WHERE active='Yes'";
                        $res_cat = mysqli_query($conn, $sql_cat);
                        while($row_cat = mysqli_fetch_assoc($res_cat))
                        {
                            echo "<option value='{$row_cat['id']}'>{$row_cat['title']}</option>";
                        }
                        ?>
                    </select>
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

                <input type="submit" name="submit" value="Add Food" class="btn-primary" />
            </div>
        </form>
    </div>
</div>

<?php include('partials/footer.php'); ?>

<?php
    if(isset($_POST['submit']))
    {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        $image_name = "";
        if(isset($_FILES['image']['name']))
        {
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_name = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            $image_name = "Food_" . time() . "." . $ext;
            $upload_path = "../images/food/";
            if(!is_dir($upload_path)) mkdir($upload_path, 0777, true);
            move_uploaded_file($image_tmp_name, $upload_path . $image_name);
        }

        $sql = "INSERT INTO tbl_food SET
            title = '$title',
            description = '$description',
            price = '$price',
            image_name = '$image_name',
            category_id = '$category_id',
            featured = '$featured',
            active = '$active'
        ";

        $res = mysqli_query($conn, $sql);

        if($res == TRUE)
        {
            $_SESSION['add'] = "Food Added Successfully";
            header("location: manage-food.php");
        }
        else
        {
            $_SESSION['add'] = "Failed to Add Food";
            header("location: add-food.php");
        }
    }
?>

