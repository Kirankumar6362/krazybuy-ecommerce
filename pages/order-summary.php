<?php
session_start();
include '../includes/db.php';

// Check if order_id and user is present
if (!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Fetch the order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html>
<head>
    <title>Order Summary - Krazy Buy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-light: #a29bfe;
            --secondary: #00b894;
            --dark: #2d3436;
            --light: #f5f6fa;
            --gray: #636e72;
            --success: #00b894;
            --warning: #fdcb6e;
            --danger: #d63031;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            min-height: 100vh;
            padding: 40px 20px;
            color: var(--dark);
        }

        .container {
            max-width: 900px;
            background: white;
            padding: 40px;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
            animation: fadeIn 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: var(--primary);
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        .order-header {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 30px;
        }

        .order-badge {
            position: absolute;
            top: 30px;
            right: 30px;
            background: var(--primary);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(108, 92, 231, 0.3);
        }

        .detail-card {
            flex: 1;
            min-width: 200px;
            background: var(--light);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        }

        .detail-card h3 {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 12px;
            font-weight: 500;
        }

        .detail-card p {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
        }

        table {
            width: 100%;
            margin: 30px 0;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        }

        th {
            background: var(--primary);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        tr:hover td {
            background: rgba(108, 92, 231, 0.05);
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .product-img:hover {
            transform: scale(1.1);
        }

        .total-row {
            background: var(--light);
            font-weight: 600;
        }

        .total-row td {
            border-bottom: none;
        }

        .total-amount {
            font-size: 20px;
            color: var(--primary);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 92, 231, 0.4);
        }

        .btn-primary:hover {
            background: #5649d1;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 92, 231, 0.4);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background: rgba(108, 92, 231, 0.1);
            transform: translateY(-2px);
        }

        .btn-icon {
            margin-right: 8px;
            font-size: 18px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-paid {
            background: rgba(0, 184, 148, 0.1);
            color: var(--success);
        }

        .status-pending {
            background: rgba(253, 203, 110, 0.1);
            color: #e17055;
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
            }
            
            .order-header {
                flex-direction: column;
                gap: 15px;
            }
            
            th, td {
                padding: 12px 8px;
                font-size: 14px;
            }
            
            .product-img {
                width: 40px;
                height: 40px;
            }
            
            .btn {
                padding: 10px 18px;
                font-size: 14px;
            }
        }

        /* Animation for table rows */
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        tbody tr {
            animation: fadeInRow 0.5s ease-out;
            animation-fill-mode: both;
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.2s; }
        tbody tr:nth-child(3) { animation-delay: 0.3s; }
        tbody tr:nth-child(4) { animation-delay: 0.4s; }
        tbody tr:nth-child(5) { animation-delay: 0.5s; }
    </style>
</head>
<body>
<div class="container">
    <h2>Order Summary</h2>
    <div class="order-badge status-<?= $order['payment_status'] === 'paid' ? 'paid' : 'pending' ?>">
        <?= ucfirst($order['payment_status']) ?>
    </div>

    <div class="order-header">
        <div class="detail-card">
            <h3>Order Code</h3>
            <p><?= htmlspecialchars($order['order_code']) ?></p>
        </div>
        
        <div class="detail-card">
            <h3>Date</h3>
            <p><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
        </div>
        
        <div class="detail-card">
            <h3>Payment ID</h3>
            <p><?= htmlspecialchars($order['payment_id']) ?: 'N/A' ?></p>
        </div>
        
        <div class="detail-card">
            <h3>Total Amount</h3>
            <p>₹<?= number_format($order['total_amount'], 2) ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="display: flex; align-items: center; gap: 15px;">
                    <?php if (!empty($item['image'])): ?>
                        <img src="../images/<?= htmlspecialchars($item['image']) ?>" class="product-img">
                    <?php else: ?>
                        <div style="width: 60px; height: 60px; background: #f5f6fa; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <span style="color: #636e72;">N/A</span>
                        </div>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($item['name']) ?></span>
                </td>
                <td>₹<?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₹<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">Total</td>
                <td class="total-amount">₹<?= number_format($order['total_amount'], 2) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="action-buttons">
        <a href="invoice.php?order_id=<?= $order_id ?>" class="btn btn-primary" target="_blank">
            <span class="btn-icon">📄</span> Download Invoice
        </a>
        <a href="orders.php" class="btn btn-outline">
            <a href="invoice.php?order_id=<?= $order['id'] ?>" class="btn-view">Invoice</a>

            <span class="btn-icon">←</span> Back to Orders
        </a>
    </div>
</div>
</body>
</html>