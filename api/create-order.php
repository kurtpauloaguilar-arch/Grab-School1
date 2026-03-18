<?php
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . '/../config/constants.php');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?? '', true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$cart = $data['cart'] ?? null;
$customer = $data['customer'] ?? null;
if (!is_array($cart) || empty($cart) || !is_array($customer)) {
    respond(400, ['ok' => false, 'error' => 'Missing cart/customer']);
}

$requiredCustomer = ['name', 'grade', 'strand', 'phone', 'section', 'room'];
foreach ($requiredCustomer as $k) {
    if (!isset($customer[$k]) || trim((string)$customer[$k]) === '') {
        respond(400, ['ok' => false, 'error' => "Missing customer.$k"]);
    }
}

// Pickup flow tables (separate from legacy tbl_order)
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

$items = [];
$total = 0.0;
foreach ($cart as $item) {
    if (!is_array($item)) continue;

    $title = trim((string)($item['name'] ?? $item['title'] ?? ''));
    $price = (float)($item['price'] ?? 0);
    $qty = (int)($item['qty'] ?? 1);
    $image = trim((string)($item['img'] ?? $item['image'] ?? ''));

    if ($title === '' || $price <= 0 || $qty <= 0) continue;

    $items[] = ['title' => $title, 'price' => $price, 'qty' => $qty, 'image' => $image];
    $total += $price * $qty;
}

if (empty($items)) {
    respond(400, ['ok' => false, 'error' => 'Cart has no valid items']);
}

$orderRef = 'GS' . strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
$customerJson = json_encode($customer) ?: '{}';

mysqli_begin_transaction($conn);
try {
    $safeRef = mysqli_real_escape_string($conn, $orderRef);
    $safeCustomer = mysqli_real_escape_string($conn, $customerJson);
    $safeTotal = number_format($total, 2, '.', '');

    $sqlOrder = "INSERT INTO tbl_pickup_order (order_ref, customer_json, total)
                 VALUES ('$safeRef', '$safeCustomer', $safeTotal)";
    if (!mysqli_query($conn, $sqlOrder)) {
        throw new Exception('Failed to create order');
    }

    $orderId = (int)mysqli_insert_id($conn);
    foreach ($items as $it) {
        $t = mysqli_real_escape_string($conn, $it['title']);
        $p = number_format((float)$it['price'], 2, '.', '');
        $q = (int)$it['qty'];
        $img = mysqli_real_escape_string($conn, $it['image']);
        $sqlItem = "INSERT INTO tbl_pickup_order_item (order_id, title, price, qty, image)
                    VALUES ($orderId, '$t', $p, $q, '$img')";
        if (!mysqli_query($conn, $sqlItem)) {
            throw new Exception('Failed to create order items');
        }
    }

    mysqli_commit($conn);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    respond(500, ['ok' => false, 'error' => 'Server error']);
}

respond(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $orderRef,
        'total' => (float)number_format($total, 2, '.', ''),
    ],
]);

// Safety: ignore any accidental trailing content
__HALT_COMPILER();

<?php
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . '/../config/constants.php');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?? '', true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$cart = $data['cart'] ?? null;
$customer = $data['customer'] ?? null;
if (!is_array($cart) || empty($cart) || !is_array($customer)) {
    respond(400, ['ok' => false, 'error' => 'Missing cart/customer']);
}

$requiredCustomer = ['name', 'grade', 'strand', 'phone', 'section', 'room'];
foreach ($requiredCustomer as $k) {
    if (!isset($customer[$k]) || trim((string)$customer[$k]) === '') {
        respond(400, ['ok' => false, 'error' => "Missing customer.$k"]);
    }
}

// Pickup flow tables (separate from legacy tbl_order)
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

$items = [];
$total = 0.0;
foreach ($cart as $item) {
    if (!is_array($item)) {
        continue;
    }

    $title = trim((string)($item['name'] ?? $item['title'] ?? ''));
    $price = (float)($item['price'] ?? 0);
    $qty = (int)($item['qty'] ?? 1);
    $image = trim((string)($item['img'] ?? $item['image'] ?? ''));

    if ($title === '' || $price <= 0 || $qty <= 0) {
        continue;
    }

    $items[] = [
        'title' => $title,
        'price' => $price,
        'qty' => $qty,
        'image' => $image,
    ];
    $total += $price * $qty;
}

if (empty($items)) {
    respond(400, ['ok' => false, 'error' => 'Cart has no valid items']);
}

$orderRef = 'GS' . strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
$customerJson = json_encode($customer);

mysqli_begin_transaction($conn);
try {
    $safeRef = mysqli_real_escape_string($conn, $orderRef);
    $safeCustomer = mysqli_real_escape_string($conn, $customerJson ?: '{}');
    $safeTotal = number_format($total, 2, '.', '');

    $sqlOrder = "INSERT INTO tbl_pickup_order (order_ref, customer_json, total)
                 VALUES ('$safeRef', '$safeCustomer', $safeTotal)";
    if (!mysqli_query($conn, $sqlOrder)) {
        throw new Exception('Failed to create order');
    }

    $orderId = (int)mysqli_insert_id($conn);
    foreach ($items as $it) {
        $t = mysqli_real_escape_string($conn, $it['title']);
        $p = number_format((float)$it['price'], 2, '.', '');
        $q = (int)$it['qty'];
        $img = mysqli_real_escape_string($conn, $it['image']);
        $sqlItem = "INSERT INTO tbl_pickup_order_item (order_id, title, price, qty, image)
                    VALUES ($orderId, '$t', $p, $q, '$img')";
        if (!mysqli_query($conn, $sqlItem)) {
            throw new Exception('Failed to create order items');
        }
    }

    mysqli_commit($conn);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    respond(500, ['ok' => false, 'error' => 'Server error']);
}

respond(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $orderRef,
        'total' => (float)number_format($total, 2, '.', ''),
    ],
]);

<?php
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . '/../config/constants.php');

function respond(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?? '', true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$cart = $data['cart'] ?? null;
$customer = $data['customer'] ?? null;
if (!is_array($cart) || empty($cart) || !is_array($customer)) {
    respond(400, ['ok' => false, 'error' => 'Missing cart/customer']);
}

$requiredCustomer = ['name', 'grade', 'strand', 'phone', 'section', 'room'];
foreach ($requiredCustomer as $k) {
    if (!isset($customer[$k]) || trim((string)$customer[$k]) === '') {
        respond(400, ['ok' => false, 'error' => "Missing customer.$k"]);
    }
}

// Create tables if needed (pickup flow with multiple items)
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

$items = [];
$total = 0.0;
foreach ($cart as $item) {
    if (!is_array($item)) continue;
    $title = trim((string)($item['name'] ?? $item['title'] ?? ''));
    $price = (float)($item['price'] ?? 0);
    $qty = (int)($item['qty'] ?? 1);
    $image = trim((string)($item['img'] ?? $item['image'] ?? ''));

    if ($title === '' || $price <= 0 || $qty <= 0) continue;

    $items[] = [
        'title' => $title,
        'price' => $price,
        'qty' => $qty,
        'image' => $image,
    ];
    $total += $price * $qty;
}

if (empty($items)) {
    respond(400, ['ok' => false, 'error' => 'Cart has no valid items']);
}

$orderRef = 'GS' . strtoupper(substr(bin2hex(random_bytes(8)), 0, 12));
$customerJson = json_encode($customer);

mysqli_begin_transaction($conn);
try {
    $safeRef = mysqli_real_escape_string($conn, $orderRef);
    $safeCustomer = mysqli_real_escape_string($conn, $customerJson);
    $safeTotal = number_format($total, 2, '.', '');

    $sqlOrder = "INSERT INTO tbl_pickup_order (order_ref, customer_json, total)
                 VALUES ('$safeRef', '$safeCustomer', $safeTotal)";
    if (!mysqli_query($conn, $sqlOrder)) {
        throw new Exception('Failed to create order');
    }

    $orderId = (int)mysqli_insert_id($conn);
    foreach ($items as $it) {
        $t = mysqli_real_escape_string($conn, $it['title']);
        $p = number_format((float)$it['price'], 2, '.', '');
        $q = (int)$it['qty'];
        $img = mysqli_real_escape_string($conn, $it['image']);
        $sqlItem = "INSERT INTO tbl_pickup_order_item (order_id, title, price, qty, image)
                    VALUES ($orderId, '$t', $p, $q, '$img')";
        if (!mysqli_query($conn, $sqlItem)) {
            throw new Exception('Failed to create order items');
        }
    }

    mysqli_commit($conn);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    respond(500, ['ok' => false, 'error' => 'Server error']);
}

respond(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $orderRef,
        'total' => (float)number_format($total, 2, '.', ''),
    ],
]);
if (!is_array($customer)) {
    api_json_response(400, ['ok' => false, 'error' => 'Customer is required']);
}

$customerName = trim((string)($customer['name'] ?? ''));
$grade = trim((string)($customer['grade'] ?? ''));
$strand = trim((string)($customer['strand'] ?? ''));
$phone = trim((string)($customer['phone'] ?? ''));
$section = trim((string)($customer['section'] ?? ''));
$room = trim((string)($customer['room'] ?? ''));

if ($customerName === '' || $grade === '' || $strand === '' || $phone === '' || $section === '' || $room === '') {
    api_json_response(400, ['ok' => false, 'error' => 'Missing customer fields']);
}

$total = 0.0;
$items = [];
foreach ($cart as $item) {
    if (!is_array($item)) continue;
    $name = trim((string)($item['name'] ?? ''));
    $img = trim((string)($item['img'] ?? ''));
    $price = (float)($item['price'] ?? 0);
    $qty = (int)($item['qty'] ?? 0);
    if ($name === '' || $qty <= 0 || $price <= 0) continue;
    $line = $price * $qty;
    $total += $line;
    $items[] = ['name' => $name, 'img' => $img, 'price' => $price, 'qty' => $qty];
}

if (count($items) === 0) {
    api_json_response(400, ['ok' => false, 'error' => 'No valid cart items']);
}

api_db_ensure_tables($conn);

$orderRef = strtoupper(bin2hex(random_bytes(8))) . '-' . preg_replace('/[^A-Z0-9]/', '', strtoupper(substr($room, 0, 10)));

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO tbl_pickup_order (order_ref, customer_name, grade, strand, phone, section, room, total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) throw new Exception(mysqli_error($conn));

    mysqli_stmt_bind_param($stmt, 'sssssssd', $orderRef, $customerName, $grade, $strand, $phone, $section, $room, $total);
    if (!mysqli_stmt_execute($stmt)) throw new Exception(mysqli_stmt_error($stmt));
    $orderId = (int)mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $itemStmt = mysqli_prepare(
        $conn,
        "INSERT INTO tbl_pickup_order_item (order_id, name, price, qty, img)
         VALUES (?, ?, ?, ?, ?)"
    );
    if (!$itemStmt) throw new Exception(mysqli_error($conn));

    foreach ($items as $it) {
        $name = $it['name'];
        $price = (float)$it['price'];
        $qty = (int)$it['qty'];
        $img = $it['img'];
        mysqli_stmt_bind_param($itemStmt, 'isdis', $orderId, $name, $price, $qty, $img);
        if (!mysqli_stmt_execute($itemStmt)) throw new Exception(mysqli_stmt_error($itemStmt));
    }
    mysqli_stmt_close($itemStmt);

    mysqli_commit($conn);
} catch (Throwable $e) {
    mysqli_rollback($conn);
    api_json_response(500, ['ok' => false, 'error' => 'Failed to create order', 'details' => $e->getMessage()]);
}

api_json_response(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $orderRef,
        'total' => round($total, 2),
        'created_at' => gmdate('c'),
    ],
]);

