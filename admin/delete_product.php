<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch product image to delete from server
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        $image_path = '../images/' . $product['image'];
        if (file_exists($image_path)) {
            unlink($image_path); // Delete image from the folder
        }

        // Delete product from database
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);

        echo "<div class='message success'>Product deleted successfully!</div>";
    } else {
        echo "<div class='message error'>Product not found.</div>";
    }
} else {
    echo "<div class='message error'>Invalid request.</div>";
}
?>

<a href="manage_products.php" class="back-btn">Back to Manage Products</a>
<a href="wishlist/add_to_wishlist.php?product_id=<?= $product['id'] ?>" class="btn-wishlist">❤️ Add to Wishlist</a>


<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        text-align: center;
        margin-top: 100px;
    }
    .message {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        display: inline-block;
        width: 60%;
    }
    .success {
        background-color: #4CAF50;
        color: white;
    }
    .error {
        background-color: #f44336;
        color: white;
    }
    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }
    .back-btn:hover {
        background-color: #0056b3;
    }
</style>
