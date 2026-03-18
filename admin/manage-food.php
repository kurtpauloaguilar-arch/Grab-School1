    <?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class= "wrapper">
            <h1>Manage Food</h1>

                <?php
                    if(isset($_SESSION['add']))
                    {
                        echo $_SESSION['add'];
                        unset($_SESSION['add']);
                    }
                    if(isset($_SESSION['delete']))
                    {
                        echo $_SESSION['delete'];
                        unset($_SESSION['delete']);
                    }
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                ?>
                <br /><br /><br />

                <!-- Button to Add Food -->
                <a href="add-food.php" class="btn-primary">Add Food</a>

                <br /><br /><br />

                <table class="tbl-full">
                    <tr>
                        <th>S.N.</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    $sql = "SELECT f.*, c.title as cat_title FROM tbl_food f LEFT JOIN tbl_category c ON f.category_id = c.id ORDER BY f.id DESC";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    $sn = 1;
                    if($count > 0)
                    {
                        while($row = mysqli_fetch_assoc($res))
                        {
                            $id = $row['id'];
                            $title = $row['title'];
                            $price = $row['price'];
                            $image_name = $row['image_name'];
                            $cat_title = $row['cat_title'] ?? 'Uncategorized';
                            $featured = $row['featured'];
                            $active = $row['active'];
                    ?>
                            <tr>
                                <td><?php echo $sn++; ?>.</td>
                                <td><?php echo $title; ?></td>
<td>&#8369;<?php echo number_format($price,2); ?></td>
                                <td>
                                    <?php 
                                    if($image_name != "")
                                    {
                                        ?>
                                        <img src="../images/food/<?php echo $image_name; ?>" width="100px" alt="<?php echo $title; ?>">
                                        <?php
                                    }
                                    else
                                    {
                                        echo "<div class='error'>Image not Added</div>";
                                    }
                                    ?>
                                </td>
                                <td><?php echo $cat_title; ?></td>
                                <td><?php echo $featured; ?></td>
                                <td><?php echo $active; ?></td>
                                <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-food.php?id=<?php echo $id; ?>" class="btn-secondary">Update</a>
                                    <a href="<?php echo SITEURL; ?>admin/delete-food.php?id=<?php echo $id; ?>" class="btn-danger">Delete</a>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    else
                    {
                        echo "<tr><td colspan=\"8\" class=\"error\">No Food Added</td></tr>";
                    }
                    ?>
                </table>
        </div>

    </div>

    <?php include('partials/footer.php'); ?>