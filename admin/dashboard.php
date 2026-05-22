<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --danger: #ef4444;
            --danger-dark: #dc2626;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--dark);
            line-height: 1.6;
        }

        .dashboard-container {
            width: 90%;
            max-width: 1200px;
            margin: 2rem auto;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(0.5rem);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .dashboard-title {
            font-size: 2.2rem;
            color: var(--dark);
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }

        .dashboard-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 5rem;
            height: 0.25rem;
            background: linear-gradient(to right, var(--primary), var(--danger));
            border-radius: 0.25rem;
        }

        .admin-nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .nav-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .nav-card:hover {
            transform: translateY(-0.5rem);
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1);
        }

        .nav-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .nav-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .nav-card p {
            color: var(--gray);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .nav-link {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary);
            color: white;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background-color: var(--primary-dark);
        }

        .logout-card {
            border-top: 0.25rem solid var(--danger);
        }

        .logout-card i {
            color: var(--danger);
        }

        .logout-link {
            background-color: var(--danger);
        }

        .logout-link:hover {
            background-color: var(--danger-dark);
        }

        .dashboard-footer {
            text-align: center;
            margin-top: 3rem;
            color: var(--gray);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1.5rem;
            }
            
            .dashboard-title {
                font-size: 1.8rem;
            }
            
            .admin-nav {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .dashboard-title {
                font-size: 1.5rem;
            }
            
            .nav-card {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1 class="dashboard-title">Admin Dashboard</h1>
            <p>Welcome back, Administrator</p>
        </header>
        
        <nav class="admin-nav">
            <div class="nav-card">
                <i class="fas fa-plus-circle"></i>
                <h3>Add Product</h3>
                <p>Create new product listings for your store</p>
                <a href="add_product.php" class="nav-link">Go to Add Product</a>
            </div>
            
            <div class="nav-card">
                <i class="fas fa-edit"></i>
                <h3>Manage Products</h3>
                <p>View, edit or remove existing products</p>
                <a href="manage_products.php" class="nav-link">Manage Products</a>
            </div>
            
            <div class="nav-card logout-card">
                <i class="fas fa-sign-out-alt"></i>
                <h3>Logout</h3>
                <p>Securely end your admin session</p>
                <a href="logout.php" class="nav-link logout-link">Logout</a>
            </div>
        </nav>
        
        <footer class="dashboard-footer">
            <p>&copy; <?php echo date("Y"); ?> Admin Dashboard. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>