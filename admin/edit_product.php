<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Get product details
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "Product not found!";
        exit();
    }
} else {
    echo "Invalid product ID!";
    exit();
}

// Update product
if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/$image");
    } else {
        $image = $product['image'];
    }

    // Update query
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, image = ? WHERE id = ?");
    $stmt->execute([$name, $price, $description, $image, $product_id]);

    echo "Product updated successfully!";
    header("Location: manage_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/style.css" />
</head>
<style>
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --secondary: #4cc9f0;
        --danger: #f72585;
        --light: #f8f9fa;
        --dark: #212529;
        --gray: #6c757d;
        --light-gray: #e9ecef;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #dfe7f1 100%);
        min-height: 100vh;
        padding: 40px 20px;
        color: var(--dark);
    }

    .container {
        max-width: 700px;
        margin: 0 auto;
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow);
        padding: 40px;
        animation: fadeIn 0.6s ease-out;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        color: var(--primary);
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: 600;
        position: relative;
        padding-bottom: 15px;
    }

    h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--secondary);
        border-radius: 3px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--dark);
        font-size: 15px;
    }

    input, textarea, select {
        padding: 12px 15px;
        border: 1px solid var(--light-gray);
        border-radius: 8px;
        font-size: 15px;
        transition: var(--transition);
        background-color: var(--light);
    }

    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    textarea {
        min-height: 120px;
        resize: vertical;
    }

    button {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 14px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        transition: var(--transition);
        margin-top: 10px;
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(67, 97, 238, 0.25);
    }

    .back-link {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--light-gray);
    }

    .back-link a {
        text-decoration: none;
        color: var(--gray);
        font-weight: 500;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .back-link a:hover {
        color: var(--primary);
    }

    .btn-wishlist {
        color: #e83e8c !important;
        font-weight: 600 !important;
    }

    .btn-wishlist:hover {
        color: #d63384 !important;
    }

    .image-preview {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }

    .image-preview img {
        max-width: 200px;
        border-radius: 8px;
        box-shadow: var(--shadow);
        border: 1px solid var(--light-gray);
        transition: var(--transition);
    }

    .image-preview img:hover {
        transform: scale(1.02);
    }

    .file-input-container {
        position: relative;
        margin-bottom: 20px;
    }

    .file-input-label {
        display: inline-block;
        padding: 12px 20px;
        background-color: var(--light);
        color: var(--dark);
        border-radius: 8px;
        border: 1px dashed var(--gray);
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
        width: 100%;
    }

    .file-input-label:hover {
        background-color: #e2e6ea;
        border-color: var(--primary);
    }

    .file-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    @media (max-width: 768px) {
        .container {
            padding: 30px 20px;
            width: 95%;
        }
        
        .back-link {
            flex-direction: column;
            gap: 15px;
        }
    }

</style>
<body>
    <div class="container">
        <h2>Edit Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="name">Product Name:</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($product['name']); ?>" required>

            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" id="price" value="<?= $product['price']; ?>" required>

            <label for="description">Description:</label>
            <textarea name="description" id="description" required><?= htmlspecialchars($product['description']); ?></textarea>

            <label for="image">Image (Leave empty to keep current image):</label>
            <input type="file" name="image" id="image">
            <p>Current Image:</p>
            <img src="../images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image" width="150">

            <button type="submit" name="update_product">Update Product</button>
        </form>
        <div class="back-link">
            <a href="manage_products.php">Back to Manage Products</a>
            <a href="wishlist/add_to_wishlist.php?product_id=<?= $product['id'] ?>" class="btn-wishlist">❤️ Add to Wishlist</a>

        </div>
    </div>
</body>
</html>
