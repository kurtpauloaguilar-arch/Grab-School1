<?php include ('partials/menu.php'); ?>
<!-- Main content start here -->
         <div class="main-content">
              <div class="wrapper">
                <h1>Dashboard</h1>

<?php 
                    // Total Categories
                    $sql = "SELECT * FROM tbl_category";
                    $res = mysqli_query($conn, $sql);
                    $total_categories = mysqli_num_rows($res);

                    // Total Foods
                    $sql = "SELECT * FROM tbl_food";
                    $res = mysqli_query($conn, $sql);
                    $total_foods = mysqli_num_rows($res);

                    // Pickup Orders (Student UI) - ensure tables exist
                    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `tbl_pickup_order` (
                      `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                      `order_ref` varchar(64) NOT NULL,
                      `customer_json` text NOT NULL,
                      `total` decimal(10,2) NOT NULL DEFAULT 0.00,
                      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                      PRIMARY KEY (`id`),
                      UNIQUE KEY `uniq_order_ref` (`order_ref`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

                    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `tbl_pickup_order_item` (
                      `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                      `order_id` int(10) UNSIGNED NOT NULL,
                      `title` varchar(255) NOT NULL,
                      `price` decimal(10,2) NOT NULL,
                      `qty` int(11) NOT NULL DEFAULT 1,
                      `image` varchar(255) NOT NULL DEFAULT '',
                      PRIMARY KEY (`id`),
                      KEY `idx_order_id` (`order_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

                    // Total Orders (from student UI checkout)
                    $sql = "SELECT COUNT(*) AS total_orders FROM tbl_pickup_order";
                    $res = mysqli_query($conn, $sql);
                    $row = $res ? mysqli_fetch_assoc($res) : null;
                    $total_orders = (int)($row['total_orders'] ?? 0);

                    // Total Revenue (from student UI checkout)
                    $sql = "SELECT COALESCE(SUM(total), 0) AS TotalRevenue FROM tbl_pickup_order";
                    $res = mysqli_query($conn, $sql);
                    $row = $res ? mysqli_fetch_assoc($res) : null;
                    $total_revenue = (float)($row['TotalRevenue'] ?? 0);
                ?>

                <div class="box-4 text-center">
                    <h1><?php echo $total_categories; ?></h1>
                    <br />
                    Categories
                </div>

                <div class="box-4 text-center">
                    <h1><?php echo $total_foods; ?></h1>
                    <br />
                    Foods
                </div>

                <div class="box-4 text-center">
                    <h1><?php echo $total_orders; ?></h1>
                    <br />
                    Total Orders
                </div>

                <div class="box-4 text-center">
<h1>&#8369;<?php echo number_format($total_revenue, 2); ?></h1>
                    <br />
                    Revenue
                </div>

                <div class="clearfix"></div>

         </div>
    </div>
<?php include ('partials/footer.php'); ?>