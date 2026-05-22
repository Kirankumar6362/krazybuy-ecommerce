<?php
session_start();
$reason = $_GET['reason'] ?? "Unknown error";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Failed</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #fff3f3;
            color: #c0392b;
            text-align: center;
            padding: 50px;
        }
        .error-box {
            border: 1px solid #e74c3c;
            display: inline-block;
            padding: 30px;
            border-radius: 10px;
            background-color: #fcecec;
        }
        h2 {
            color: #e74c3c;
        }
        a {
            text-decoration: none;
            background-color: #c0392b;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="error-box">
        <h2>Payment Failed</h2>
        <p>We're sorry, but your payment was unsuccessful.</p>
        <p><strong>Reason:</strong> <?= htmlspecialchars($reason) ?></p>
        <a href="checkout.php">Try Again</a>
    </div>
</body>
</html>
