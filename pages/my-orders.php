<?php
session_start();
include '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders for the user
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #c9d6ff, #e2e2e2);
        margin: 0;
        padding: 0;
    }

    h2 {
        text-align: center;
        margin: 20px 0;
        font-size: 28px;
        color: #333;
    }

    .table-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    thead {
        background-color: #283e51;
        color: white;
    }

    th, td {
        padding: 14px 16px;
        text-align: center;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    @media (max-width: 600px) {
        th, td {
            padding: 10px 8px;
            font-size: 13px;
        }

        h2 {
            font-size: 22px;
        }
    }

    p {
        text-align: center;
        font-size: 16px;
        color: #555;
    }


    </style>
</head>
<body>

<h2>My Orders</h2>

<?php if (count($orders) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Order Code</th>
                <th>Total Amount</th>
                <th>Payment Status</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['order_code']) ?></td>
                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                <td><?= ucfirst($order['payment_status']) ?></td>
                <td><?= date("d M Y", strtotime($order['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="text-align: center;">No orders found.</p>
<?php endif; ?>

</body>
</html>
