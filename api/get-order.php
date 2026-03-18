<?php
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . '/../config/constants.php');

function respond(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$ref = isset($_GET['ref']) ? trim((string)$_GET['ref']) : '';
if ($ref === '') {
    respond(400, ['ok' => false, 'error' => 'Missing ref']);
}

$safeRef = mysqli_real_escape_string($conn, $ref);

// If tables don't exist yet, just return not found.
$check = mysqli_query($conn, "SHOW TABLES LIKE 'tbl_pickup_order'");
if (!$check || mysqli_num_rows($check) === 0) {
    respond(404, ['ok' => false, 'error' => 'Order not found']);
}

$sql = "SELECT id, order_ref, customer_json, total, created_at
        FROM tbl_pickup_order
        WHERE order_ref='$safeRef'
        LIMIT 1";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    respond(404, ['ok' => false, 'error' => 'Order not found']);
}

$order = mysqli_fetch_assoc($res);
$orderId = (int)$order['id'];

$items = [];
$resItems = mysqli_query($conn, "SELECT title, price, qty, image FROM tbl_pickup_order_item WHERE order_id=$orderId ORDER BY id ASC");
if ($resItems) {
    while ($row = mysqli_fetch_assoc($resItems)) {
        $items[] = [
            'name' => $row['title'],
            'price' => (float)$row['price'],
            'qty' => (int)$row['qty'],
            'img' => $row['image'],
        ];
    }
}

$customer = json_decode($order['customer_json'] ?? '', true);
if (!is_array($customer)) $customer = [];

respond(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $order['order_ref'],
        'created_at' => $order['created_at'],
        'total' => (float)$order['total'],
        'customer' => $customer,
        'items' => $items,
    ],
]);

// Safety: ignore any accidental trailing content
__HALT_COMPILER();

<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    api_json_response(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$orderRef = trim((string)($_GET['ref'] ?? ''));
if ($orderRef === '') {
    api_json_response(400, ['ok' => false, 'error' => 'Missing ref']);
}

api_db_ensure_tables($conn);

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, order_ref, created_at, customer_name, grade, strand, phone, section, room, total
     FROM tbl_pickup_order
     WHERE order_ref = ?
     LIMIT 1"
);
if (!$stmt) {
    api_json_response(500, ['ok' => false, 'error' => 'DB error', 'details' => mysqli_error($conn)]);
}
mysqli_stmt_bind_param($stmt, 's', $orderRef);
if (!mysqli_stmt_execute($stmt)) {
    api_json_response(500, ['ok' => false, 'error' => 'DB error', 'details' => mysqli_stmt_error($stmt)]);
}
$res = mysqli_stmt_get_result($stmt);
$order = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$order) {
    api_json_response(404, ['ok' => false, 'error' => 'Order not found']);
}

$orderId = (int)$order['id'];
$itemStmt = mysqli_prepare(
    $conn,
    "SELECT name, price, qty, img
     FROM tbl_pickup_order_item
     WHERE order_id = ?
     ORDER BY id ASC"
);
if (!$itemStmt) {
    api_json_response(500, ['ok' => false, 'error' => 'DB error', 'details' => mysqli_error($conn)]);
}
mysqli_stmt_bind_param($itemStmt, 'i', $orderId);
if (!mysqli_stmt_execute($itemStmt)) {
    api_json_response(500, ['ok' => false, 'error' => 'DB error', 'details' => mysqli_stmt_error($itemStmt)]);
}
$itemsRes = mysqli_stmt_get_result($itemStmt);
$items = [];
if ($itemsRes) {
    while ($row = mysqli_fetch_assoc($itemsRes)) {
        $row['price'] = (float)$row['price'];
        $row['qty'] = (int)$row['qty'];
        $items[] = $row;
    }
}
mysqli_stmt_close($itemStmt);

api_json_response(200, [
    'ok' => true,
    'order' => [
        'order_ref' => $order['order_ref'],
        'created_at' => $order['created_at'],
        'total' => (float)$order['total'],
        'customer' => [
            'name' => $order['customer_name'],
            'grade' => $order['grade'],
            'strand' => $order['strand'],
            'phone' => $order['phone'],
            'section' => $order['section'],
            'room' => $order['room'],
        ],
        'items' => $items,
    ],
]);

