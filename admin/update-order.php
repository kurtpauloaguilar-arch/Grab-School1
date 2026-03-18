<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>

        <br><br>

        <?php
            if(isset($_SESSION['update_order']))
            {
                echo $_SESSION['update_order'];
                unset($_SESSION['update_order']);
            }
        ?>

        <?php
            $pickup_id = isset($_GET['pickup_id']) ? (int)$_GET['pickup_id'] : 0;

            if ($pickup_id > 0) {
                // Pickup order (student UI)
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

                $sql = "SELECT id, order_ref, customer_json, total, created_at
                        FROM tbl_pickup_order
                        WHERE id=$pickup_id
                        LIMIT 1";
                $res = mysqli_query($conn, $sql);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                if (!$row) {
                    echo "<div class='error'>Pickup order not found.</div>";
                } else {
                    $customer = json_decode($row['customer_json'] ?? '', true);
                    if (!is_array($customer)) $customer = [];

                    $items = [];
                    $resItems = mysqli_query($conn, "SELECT title, price, qty, image FROM tbl_pickup_order_item WHERE order_id=$pickup_id ORDER BY id ASC");
                    if ($resItems) {
                        while ($it = mysqli_fetch_assoc($resItems)) {
                            $items[] = $it;
                        }
                    }
                    ?>

                    <div class="form-container">
                        <div style="margin-bottom: 12px;">
                            <a href="<?php echo SITEURL; ?>admin/manage-order.php" class="btn-secondary">Back</a>
                        </div>

                        <div class="form-group">
                            <label>Order Ref</label>
                            <p style="font-family: monospace;"><?php echo htmlspecialchars($row['order_ref']); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Order Date</label>
                            <p><?php echo htmlspecialchars($row['created_at']); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Student Name</label>
                            <p><?php echo htmlspecialchars((string)($customer['name'] ?? '')); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Grade / Strand</label>
                            <p>
                                <?php echo htmlspecialchars((string)($customer['grade'] ?? '')); ?>
                                <?php if (!empty($customer['strand'])) { echo ' / ' . htmlspecialchars((string)$customer['strand']); } ?>
                            </p>
                        </div>

                        <div class="form-group">
                            <label>Contact</label>
                            <p><?php echo htmlspecialchars((string)($customer['phone'] ?? '')); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Section</label>
                            <p><?php echo htmlspecialchars((string)($customer['section'] ?? '')); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Room</label>
                            <p><?php echo htmlspecialchars((string)($customer['room'] ?? '')); ?></p>
                        </div>

                        <div class="form-group">
                            <label>Items</label>
                            <?php if (empty($items)) { ?>
                                <p class="error">No items found for this order.</p>
                            <?php } else { ?>
                                <table class="tbl-full">
                                    <tr>
                                        <th>Food</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                    <?php foreach ($items as $it) {
                                        $p = (float)$it['price'];
                                        $q = (int)$it['qty'];
                                        $line = $p * $q;
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($it['title']); ?></td>
                                            <td>₱<?php echo number_format($p, 2); ?></td>
                                            <td><?php echo $q; ?></td>
                                            <td>₱<?php echo number_format($line, 2); ?></td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            <?php } ?>
                        </div>

                        <div class="form-group">
                            <label>Order Total</label>
                            <p><strong>₱<?php echo number_format((float)$row['total'], 2); ?></strong></p>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "<div class='error'>Pickup order ID is missing.</div>";
                echo "<br><a href='" . SITEURL . "admin/manage-order.php' class='btn-secondary'>Back to orders</a>";
            }
        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>

