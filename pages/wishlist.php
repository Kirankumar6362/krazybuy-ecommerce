<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$wishlist_items = []; // Initialize as empty array

try {
    // Fetch wishlist with product details
    $stmt = $conn->prepare("SELECT p.* FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
    $stmt->execute([$user_id]);
    $wishlist_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle database errors gracefully
    error_log("Database error: " . $e->getMessage());
    $wishlist_items = []; // Ensure it remains an array even if query fails
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - KrazyBuy</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            color: #1f2937;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: #111827;
            animation: fadeIn 1s ease-in-out;
        }

        .wishlist-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            animation: fadeInUp 1s ease-in-out;
        }

        .wishlist-item {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px 25px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .wishlist-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .item-details {
            flex: 1;
        }

        .item-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 8px;
        }

        .item-description {
            font-size: 0.95rem;
            color: #6b7280;
        }

        .item-price {
            font-size: 1.1rem;
            color: #10b981;
            font-weight: 600;
            margin-top: 6px;
        }

        .remove-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .remove-btn:hover {
            background: linear-gradient(135deg, #dc2626, #991b1b);
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>My Wishlist</h2>

        <?php if (!empty($wishlist_items)): ?>
            <div class="wishlist-list">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="wishlist-item">
                        <div class="item-details">
                            <p class="item-title"><?= htmlspecialchars($item['name']) ?></p>
                            <p class="item-description"><?= htmlspecialchars($item['description']) ?></p>
                            <p class="item-price">₹<?= number_format($item['price']) ?></p>
                        </div>
                    <form action="remove_wishlist.php" method="POST" style="display:inline;">
    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
    <button type="submit" class="remove-btn">Remove</button>
</form>




                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center;">Your wishlist is empty.</p>
        <?php endif; ?>
    </div>
</body>
</html>
