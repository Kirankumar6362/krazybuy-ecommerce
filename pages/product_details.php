<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo "Product ID is missing.";
    exit();
}

$product_id = $_GET['id'];

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    echo "Product not found.";
    exit();
}

// Submit review
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rating']) && isset($_POST['review'])) {
    $rating = intval($_POST['rating']);
    $review = trim($_POST['review']);
    $user_id = $_SESSION['user_id'];

    if ($rating >= 1 && $rating <= 5 && !empty($review)) {
        $insert = $conn->prepare("INSERT INTO reviews (user_id, product_id, rating, review, created_at) VALUES (?, ?, ?, ?, NOW())");
        $insert->execute([$user_id, $product_id, $rating, $review]);
    }
}

// Fetch reviews with usernames
$review_stmt = $conn->prepare("
    SELECT r.*, u.username AS reviewer_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE product_id = ? 
    ORDER BY created_at DESC
");


$review_stmt->execute([$product_id]);
$reviews = $review_stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate average rating
$avg_stmt = $conn->prepare("SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_reviews FROM reviews WHERE product_id = ?");
$avg_stmt->execute([$product_id]);
$avg_data = $avg_stmt->fetch(PDO::FETCH_ASSOC);
$avg_rating = round($avg_data['avg_rating'], 1);
$total_reviews = $avg_data['total_reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> - KrazyBuy</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad0c4, #fbc2eb, #a6c1ee);
        background-size: 400% 400%;
        animation: gradientBG 20s ease infinite;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container {
        max-width: 960px;
        margin: 40px auto;
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
    }

    .product {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .product img {
        max-width: 300px;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .product-info {
        flex: 1;
    }

    h2 {
        color: #3c3c3c;
        margin-bottom: 10px;
    }

    .price {
        font-size: 26px;
        color: #e63946;
        margin: 10px 0;
        font-weight: bold;
    }

    .rating {
        color: #fbc531;
        font-size: 20px;
        margin-bottom: 10px;
    }

    .btn {
        background: linear-gradient(to right, #ff758c, #ff7eb3);
        border: none;
        padding: 10px 22px;
        color: #fff;
        font-weight: bold;
        border-radius: 25px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-top: 10px;
        margin-right: 10px;
    }

    .btn:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(255, 118, 153, 0.4);
    }

    form textarea, form select {
        width: 100%;
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
        margin-top: 5px;
        margin-bottom: 10px;
    }

    form textarea {
        height: 100px;
        resize: vertical;
    }

    h3 {
        margin-top: 40px;
        color: #2d2d2d;
        font-size: 24px;
    }

    .review {
        border-top: 1px solid #ddd;
        padding-top: 15px;
        margin-top: 15px;
    }

    .review strong {
        display: block;
        font-weight: bold;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .review small {
        display: block;
        color: #666;
        margin-bottom: 8px;
    }

    .review p {
        color: #333;
        line-height: 1.5;
    }
</style>


</head>
<body>

<div class="container">
    <div class="product">
        <img src="../images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <div class="product-info">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <div class="price">₹<?= number_format($product['price'], 2) ?></div>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            <div class="rating">
                <?= $avg_rating ?> ★ (<?= $total_reviews ?> reviews) 
            </div>
         <form method="POST" action="cart.php" style="display:inline;">
    <input type="hidden" name="product_id" value="<?= $product_id ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
</form>
<form method="POST" action="add_to_wishlist.php" style="display:inline;">
    <input type="hidden" name="product_id" value="<?= $product_id ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" name="❤️ Add to Wishlist" class="btn">Add to Wishlist</button>
</form>




        </div>
    </div>

    <h3>Write a Review</h3>
    <form method="POST">
        <label for="rating">Rating:</label>
        <select name="rating" id="rating" required>
            <option value="">-- Select --</option>
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>"><?= $i ?> ★</option>
            <?php endfor; ?>
        </select>
        <br><br>
        <label for="review">Review:</label>
        <textarea name="review" id="review" required></textarea>
        <br><br>
        <button type="submit" class="btn">Submit Review</button>
    </form>

    <h3>Customer Reviews</h3>
    <?php if ($reviews): ?>
        <?php foreach ($reviews as $rev): ?>
            <div class="review">
                <strong><?= htmlspecialchars($rev['reviewer_name']) ?> (<?= $rev['rating'] ?> ★)</strong>
                <small><?= date("F j, Y, g:i a", strtotime($rev['created_at'])) ?></small>
                <p><?= isset($rev['review']) ? nl2br(htmlspecialchars($rev['review'])) : 'No review provided.' ?></p>

            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No reviews yet. Be the first to write one!</p>
    <?php endif; ?>
</div>

</body>
</html>
