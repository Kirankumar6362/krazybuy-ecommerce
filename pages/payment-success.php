<?php
session_start();
include '../includes/db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Common function to generate order code
function generateOrderCode($user_id) {
    $prefix = 'ORD';
    $date = date('Ymd');
    $random = strtoupper(bin2hex(random_bytes(3)));
    return $prefix . '-' . $date . '-' . $user_id . '-' . $random;
}

// ✅ Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch cart items
$stmt = $conn->prepare("SELECT c.product_id, c.quantity, p.price 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cartItems)) {
    die("Cart is empty. Cannot place order.");
}

// ✅ Calculate total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

$order_code = generateOrderCode($user_id);

// ✅ 🟡 Handle COD Order
if (isset($_POST['cod_order'])) {
    $payment_id = 'COD-' . strtoupper(bin2hex(random_bytes(4))); // Fake ID
    $payment_status = 'pending'; // or 'cod'

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_code, total_amount, payment_id, payment_status, created_at) 
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $order_code, $total, $payment_id, $payment_status]);
    $order_id = $conn->lastInsertId();

    // Insert order items
    foreach ($cartItems as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) 
                                VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    // Clear cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // Redirect to summary
    header("Location: order-summary.php?order_id=" . $order_id);
    exit();
}

// ✅ 🟢 Handle Razorpay Payment Order
if (isset($_POST['payment_id'])) {
    $payment_id = $_POST['payment_id'];
    $payment_status = 'success';

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_code, total_amount, payment_id, payment_status, created_at) 
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $order_code, $total, $payment_id, $payment_status]);
    $order_id = $conn->lastInsertId();

    // Insert order items
    foreach ($cartItems as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) 
                                VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    // Clear cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // Redirect to summary
    header("Location: order-summary.php?order_id=" . $order_id);
    exit();
}

// ❌ If neither payment method detected
die("Invalid payment method.");
?>
