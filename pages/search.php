<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($query !== '') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
    $stmt->execute(["%$query%"]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - KrazyBuy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #e3e6e6;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: left;
            color: #0f1111;
            font-size: 22px;
            margin-bottom: 20px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .product:hover {
            transform: scale(1.02);
        }

        .product img {
            max-width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .product h3 {
            font-size: 16px;
            color: #0f1111;
            margin-bottom: 6px;
            text-align: left;
        }

        .product .stars {
            color: #ffa41c;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .product p.price {
            color: #B12704;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: left;
        }

        .product a {
            margin-top: auto;
            text-align: center;
            text-decoration: none;
            background-color: #ffd814;
            color: #0f1111;
            padding: 8px;
            border-radius: 4px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            border: 1px solid #fcd200;
            display: block;
        }

        .product a:hover {
            background-color: #f7ca00;
        }

        .no-results {
            text-align: center;
            color: #555;
            margin-top: 50px;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <h2>Search Results for "<?= htmlspecialchars($query) ?>"</h2>

    <?php if (empty($products)): ?>
        <p class="no-results">No products found matching your search.</p>
    <?php else: ?>
        <div class="product-list">
            <?php foreach ($products as $product): ?>
                <div class="product">
                    <?php if (!empty($product['image'])): ?>
                        <img src="../images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="stars">★★★★☆ (4.0)</div>
                    <p class="price">₹<?= number_format($product['price'], 2) ?></p>
                    <a href="product.php?id=<?= $product['id'] ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</body>
</html>
