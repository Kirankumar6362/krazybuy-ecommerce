<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include DB connection (adjust path as needed)
include '../includes/db.php';

$userId = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "User not found.";
        exit();
    }
} catch (PDOException $e) {
    echo "Error fetching user: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .profile-card {
            max-width: 500px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 0 10px #eee;
        }
        .profile-card h2 {
            margin-top: 0;
        }
        .profile-card p {
            font-size: 18px;
            margin: 10px 0;
        }
        .btn-back {
            margin-top: 20px;
            padding: 10px 16px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <h2>Welcome, <?= htmlspecialchars($user['name']) ?> 👋</h2>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <a class="btn-back" href="../dashboard.php">← Back to Dashboard</a>
    </div>
</body>
</html>
