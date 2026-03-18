    <?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class= "wrapper">
            <h1>Manage Order</h1>
            
                <?php
                    if(isset($_SESSION['update_order']))
                    {
                        echo $_SESSION['update_order'];
                        unset($_SESSION['update_order']);
                    }
                ?>
                <br /><br /><br />

                <?php
                // Pickup Orders (from student UI checkout flow)
                // Ensure tables exist (safe no-op if already created)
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

                $pickupSql = "SELECT po.id, po.order_ref, po.customer_json, po.total, po.created_at,
                                     COUNT(poi.id) AS item_count
                              FROM tbl_pickup_order po
                              LEFT JOIN tbl_pickup_order_item poi ON poi.order_id = po.id
                              GROUP BY po.id
                              ORDER BY po.id DESC";
                $pickupRes = mysqli_query($conn, $pickupSql);
                ?>

                <h2 style="margin-top: 0;">Pickup Orders (Student UI)</h2>
                <table class="tbl-full">
                    <tr>
                        <th>S.N.</th>
                        <th>Order Ref</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Order Date</th>
                        <th>Student</th>
                        <th>Contact</th>
                        <th>Section</th>
                        <th>Room</th>
                        <th>Details</th>
                    </tr>

                    <?php
                    $sn = 1;
                    if ($pickupRes && mysqli_num_rows($pickupRes) > 0) {
                        while ($row = mysqli_fetch_assoc($pickupRes)) {
                            $customer = json_decode($row['customer_json'] ?? '', true);
                            if (!is_array($customer)) $customer = [];

                            $studentName = $customer['name'] ?? '';
                            $contact = $customer['phone'] ?? '';
                            $section = $customer['section'] ?? '';
                            $room = $customer['room'] ?? '';
                            $orderRef = $row['order_ref'];
                            $total = (float)$row['total'];
                            $date = $row['created_at'];
                            $itemCount = (int)$row['item_count'];
                            $pickupId = (int)$row['id'];
                            ?>
                            <tr>
                                <td><?php echo $sn++; ?>.</td>
                                <td><span style="font-family: monospace;"><?php echo htmlspecialchars($orderRef); ?></span></td>
                                <td><?php echo $itemCount; ?></td>
                                <td>₱<?php echo number_format($total, 2); ?></td>
                                <td><?php echo htmlspecialchars($date); ?></td>
                                <td><?php echo htmlspecialchars($studentName); ?></td>
                                <td><?php echo htmlspecialchars($contact); ?></td>
                                <td><?php echo htmlspecialchars($section); ?></td>
                                <td><?php echo htmlspecialchars($room); ?></td>
                                <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-order.php?pickup_id=<?php echo $pickupId; ?>" class="btn-secondary">View</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan=\"10\" class=\"error\">No Pickup Orders Available</td></tr>";
                    }
                    ?>
                </table>

                <br /><br />
        </div>

    </div>

    <?php include('partials/footer.php'); ?>