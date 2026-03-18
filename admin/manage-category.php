    <?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class= "wrapper">
            <h1>Manage Category</h1>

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

                <!-- Button to Add Category -->
                <a href="add-category.php" class="btn-primary">Add Category</a>

                <br /><br /><br />

                <table class="tbl-full">
                    <tr>
                        <th>S.N.</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Started</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    $sql = "SELECT * FROM tbl_category ORDER BY id DESC";
                    $res = mysqli_query($conn, $sql);
                    $count = mysqli_num_rows($res);
                    $sn = 1;
                    if($count > 0)
                    {
                        while($row = mysqli_fetch_assoc($res))
                        {
                            $id = $row['id'];
                            $title = $row['title'];
                            $image_name = $row['image_name'];
                            $featured = $row['featured'];
                            $active = $row['active'];
                    ?>
                            <tr>
                                <td><?php echo $sn++; ?>.</td>
                                <td><?php echo $title; ?></td>
                                <td>
                                    <?php 
                                    if($image_name != "")
                                    {
                                        ?>
                                        <img src="../images/category/<?php echo $image_name; ?>" width="100px" alt="<?php echo $title; ?>">
                                        <?php
                                    }
                                    else
                                    {
                                        echo "<div class='error'>Image not Added</div>";
                                    }
                                    ?>
                                </td>
                                <td><?php echo $featured; ?></td>
                                <td><?php echo $active; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($row['created_at'] ?? 'now')); ?></td>
                                <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class="btn-secondary">Update</a>
                                    <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>" class="btn-danger">Delete</a>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    else
                    {
                        echo "<tr><td colspan=\"7\" class=\"error\">No Category Added</td></tr>";
                    }
                    ?>
                </table>
        </div>

    </div>

    <?php include('partials/footer.php'); ?>