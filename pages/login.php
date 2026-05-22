<?php
include('../includes/db.php');  // Include the database connection
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare the SQL query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['id']; // Store user ID in session
        $_SESSION['user_name'] = $user['name']; // Optional: store name
        header("Location: ../index.php"); // Redirect to home page
        exit();
    } else {
        // Invalid login
        $error_message = "❌ Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KrazyBuy - Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #f3faff, #dff2ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .shopping-icons {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      overflow: hidden;
      z-index: 0;
    }

    .shopping-icons i {
      position: absolute;
      font-size: 24px;
      color: #1e90ff;
      opacity: 0.2;
      animation: float 10s linear infinite;
    }

    @keyframes float {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      30% { opacity: 0.4; }
      100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
    }

    .login-box {
      position: relative;
      z-index: 1;
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      max-width: 420px;
      width: 90%;
      animation: slideIn 1s ease;
    }

    @keyframes slideIn {
      from { transform: translateY(-20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .login-box h2 {
      text-align: center;
      color: #1e90ff;
      margin-bottom: 20px;
    }

    .error-message {
      text-align: center;
      color: red;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      font-weight: 600;
      margin-bottom: 5px;
      display: block;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.3s;
    }

    .form-group input:focus {
      border-color: #1e90ff;
      box-shadow: 0 0 0 3px rgba(30,144,255,0.1);
    }

    .login-btn {
      width: 100%;
      padding: 14px;
      border: none;
      background: #1e90ff;
      color: white;
      font-weight: bold;
      font-size: 16px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #0072ce;
    }

    .login-footer {
      text-align: center;
      margin-top: 20px;
      color: #555;
    }

    .login-footer a {
      color: #1e90ff;
      font-weight: 600;
      text-decoration: none;
    }

    @media (max-width: 500px) {
      .login-box {
        padding: 30px 20px;
      }
    }
  </style>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const container = document.createElement("div");
      container.className = "shopping-icons";
      for (let i = 0; i < 20; i++) {
        const icon = document.createElement("i");
        icon.innerHTML = "🛍️";
        icon.style.left = Math.random() * 100 + "vw";
        icon.style.animationDuration = (10 + Math.random() * 10) + "s";
        icon.style.fontSize = (16 + Math.random() * 20) + "px";
        container.appendChild(icon);
      }
      document.body.appendChild(container);
    });
  </script>
</head>
<body>
  <div class="login-box">
    <h2>Welcome to KrazyBuy</h2>

    <?php if (isset($error_message)): ?>
      <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="email">Email or Username</label>
        <input type="text" id="email" name="email" placeholder="Enter your email or username" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="login-btn" name="login">Login</button>
    </form>
    <div class="login-footer">
      Don’t have an account? <a href="register.php">Sign up</a>
    </div>
  </div>
</body>
</html>
