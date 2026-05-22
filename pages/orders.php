<?php
session_start();
include '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - KrazyBuy</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- Replace with your CSS path -->
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #f7f0ff, #e4d9f7);
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .order-table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .order-table th, .order-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .order-table th {
            background: #6c5ce7;
            color: white;
        }
        .order-table tr:hover {
            background: #f3f3f3;
        }
        .btn-view {
            padding: 6px 12px;
            background: #6c5ce7;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
        }
        .btn-view:hover {
            background: #5945c1;
        }
    </style>
</head>
<body>

    <h2>My Orders</h2>

    <?php if (count($orders) > 0): ?>
        <table class="order-table">
            <thead>
                <tr>
                    <th>Order Code</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['order_code']) ?></td>
                    <td><?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></td>
                    <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                    <td><?= ucfirst($order['payment_status']) ?></td>
                    <td><a class="btn-view" href="order-summary.php?order_id=<?= $order['id'] ?>">View Details</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">You have not placed any orders yet.</p>
    <?php endif; ?>
<a href="invoice.php?order_id=<?= $order['id'] ?>" class="btn-view">Invoice</a>

</body>
</html>
