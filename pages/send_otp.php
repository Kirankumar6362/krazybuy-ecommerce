<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mobile = trim($_POST['mobile']);

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = "Invalid mobile number.";
    } else {
        $_SESSION['mobile'] = $mobile;
        $_SESSION['otp'] = '123456'; // Dummy OTP for development
        header("Location: verify_otp.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login via OTP</title>
    <style>
        body {
            background: #f2f4f8;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 320px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login via Mobile</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="mobile" placeholder="Enter Mobile Number" required pattern="\d{10}">
            <button type="submit">Send OTP</button>
        </form>
    </div>
</body>
</html>
