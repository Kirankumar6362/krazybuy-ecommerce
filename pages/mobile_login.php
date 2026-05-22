<?php
session_start();
$message = "";

// Handle OTP send
if (isset($_POST['send_otp'])) {
    $mobile = trim($_POST['mobile']);

    // Dummy OTP for testing
    $otp = "123456";
    $_SESSION['mobile'] = $mobile;
    $_SESSION['otp'] = $otp;

    $show_otp_form = true;
}

// Handle OTP verification
if (isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);

    if (isset($_SESSION['otp']) && $entered_otp === $_SESSION['otp']) {
        $message = "<p class='success'>Login successful for mobile: <b>" . $_SESSION['mobile'] . "</b></p>";
        unset($_SESSION['otp']);
        unset($_SESSION['mobile']);
        $show_otp_form = false;
    } else {
        $message = "<p class='error'>Invalid OTP. Please try again.</p>";
        $show_otp_form = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mobile OTP Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #dfe9f3, #ffffff);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #3f37c9;
        }
        form {
            margin-top: 20px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #3f37c9;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #4361ee;
        }
        .success {
            color: green;
            text-align: center;
            font-weight: bold;
        }
        .error {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Login with Mobile</h2>
    <?= $message ?>

    <?php if (!isset($show_otp_form)) { ?>
        <form method="POST">
            <input type="text" name="mobile" placeholder="Enter Mobile Number" required>
            <input type="submit" name="send_otp" value="Send OTP">
        </form>
    <?php } else { ?>
        <form method="POST">
            <input type="text" name="otp" placeholder="Enter OTP (123456)" required>
            <input type="submit" name="verify_otp" value="Verify OTP">
        </form>
    <?php } ?>
</div>
</body>
</html>
