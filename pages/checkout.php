<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
$user_id = $_SESSION['user_id'];

// Fetch cart items
$stmt = $conn->prepare("SELECT c.product_id, c.quantity, p.name, p.price 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    echo "<p style='text-align:center;'>Your cart is empty!</p>";
    exit();
}

// Total amount
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Krazy Buy</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Baloo+2:wght@500&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background-image: 
            linear-gradient(rgba(248, 249, 250, 0.9), rgba(248, 249, 250, 0.9)),
            url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path d="M30,20 L70,20 L80,40 L90,40 L70,80 L30,80 L10,40 L20,40 Z" fill="none" stroke="%23e0e0e0" stroke-width="1"/><path d="M30,30 L40,50 L60,50 L70,30" fill="none" stroke="%23e0e0e0" stroke-width="1"/><circle cx="30" cy="80" r="8" fill="none" stroke="%23e0e0e0" stroke-width="1"/><circle cx="70" cy="80" r="8" fill="none" stroke="%23e0e0e0" stroke-width="1"/></svg>');
        background-size: 150px;
        background-position: center;
    }

    .checkout-container {
        background: #ffffff;
        border-radius: 20px;
        padding: 40px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .checkout-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: linear-gradient(90deg, #4CAF50, #8BC34A, #CDDC39);
        background-size: 200% 200%;
        animation: gradientBG 8s ease infinite;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    h2 {
        text-align: center;
        color: #2E7D32;
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: 700;
        position: relative;
    }

    h2::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: #8BC34A;
        border-radius: 2px;
    }

    .shipment-track {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 25px 0;
        position: relative;
        padding: 0 20px;
    }

    .track-line {
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        height: 4px;
        background: #E0E0E0;
        z-index: 0;
    }

    .track-progress {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 50%;
        height: 4px;
        background: #4CAF50;
        z-index: 1;
        transition: width 0.5s ease;
    }

    .track-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 2;
    }

    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: 3px solid #E0E0E0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .step-icon.active {
        border-color: #4CAF50;
        background: #4CAF50;
        color: white;
    }

    .step-icon.completed {
        border-color: #8BC34A;
        background: #8BC34A;
        color: white;
    }

    .step-label {
        font-size: 12px;
        color: #757575;
        text-align: center;
        font-weight: 500;
    }

    .summary {
        margin: 25px 0;
        position: relative;
        padding: 20px;
        border-radius: 12px;
        background: #f8f9fa;
        border: 1px solid #EEEEEE;
    }

    .summary ul {
        list-style: none;
        padding: 0;
    }

    .summary li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px dashed #E0E0E0;
        font-size: 16px;
        color: #424242;
    }

    .summary li:last-child {
        border-bottom: none;
    }

    .summary li span:first-child {
        font-weight: 600;
        color: #2d3436;
    }

    .summary li span:last-child {
        font-family: 'Baloo 2', cursive;
        color: #2E7D32;
    }

    .total {
        text-align: right;
        margin-top: 20px;
        font-size: 22px;
        font-weight: 700;
        color: #212121;
    }

    .payment-options {
        margin: 25px 0;
        padding: 20px;
        border-radius: 12px;
        background: #f8f9fa;
        border: 1px solid #EEEEEE;
    }

    .payment-option {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .payment-option:last-child {
        margin-bottom: 0;
    }

    .payment-option input {
        margin-right: 10px;
    }

    .payment-option label {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .payment-icon {
        margin-right: 10px;
        font-size: 20px;
    }

    #pay-button {
        margin-top: 20px;
        width: 100%;
        background: linear-gradient(135deg, #4CAF50, #8BC34A);
        color: white;
        font-size: 18px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
    }

    #pay-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4);
    }

    #pay-button:active {
        transform: translateY(0);
    }

    .package-icon {
        text-align: center;
        margin: 20px 0;
        font-size: 48px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Confetti animation */
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background-color: #f00;
        opacity: 0;
    }

    @keyframes confettiFall {
        0% { transform: translateY(-100px) rotate(0deg); opacity: 1; }
        100% { transform: translateY(500px) rotate(360deg); opacity: 0; }
    }

    @media (max-width: 600px) {
        .checkout-container {
            padding: 25px;
        }

        h2 {
            font-size: 24px;
        }

        .summary li {
            font-size: 14px;
        }

        .total {
            font-size: 20px;
        }

        #pay-button {
            font-size: 16px;
            padding: 14px;
        }
    }
    </style>
</head>
<body>
<div class="checkout-container">
    <h2>Order Checkout</h2>
    
    <div class="shipment-track">
        <div class="track-line"></div>
        <div class="track-progress" id="track-progress"></div>
        
        <div class="track-step">
            <div class="step-icon completed">🛒</div>
            <div class="step-label">Cart</div>
        </div>
        
        <div class="track-step">
            <div class="step-icon active">📝</div>
            <div class="step-label">Checkout</div>
        </div>
        
        <div class="track-step">
            <div class="step-icon">🚚</div>
            <div class="step-label">Shipping</div>
        </div>
        
        <div class="track-step">
            <div class="step-icon">🏠</div>
            <div class="step-label">Delivered</div>
        </div>
    </div>
    
    <div class="package-icon">📦</div>
    
    <div class="summary">
        <ul>
            <?php foreach ($cart_items as $item): ?>
                <li>
                    <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="total">Total: ₹<?= number_format($total_amount, 2) ?></div>
    </div>
    
    <div class="payment-options">
        <div class="payment-option">
            <input type="radio" id="online" name="payment_method" value="online" checked>
            <label for="online">
                <span class="payment-icon">💳</span>
                Pay Online (Razorpay)
            </label>
        </div>
        <div class="payment-option">
            <input type="radio" id="cod" name="payment_method" value="cod">
            <label for="cod">
                <span class="payment-icon">💰</span>
                Cash on Delivery (COD)
            </label>
        </div>
    </div>
    
    <button id="pay-button">Complete Order</button>
</div>

<script>
    // Create confetti elements
    function createConfetti() {
        const colors = ['#4CAF50', '#8BC34A', '#FFEB3B', '#2196F3', '#9C27B0'];
        const container = document.querySelector('.checkout-container');
        
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.width = Math.random() * 8 + 5 + 'px';
            confetti.style.height = Math.random() * 8 + 5 + 'px';
            confetti.style.animation = `confettiFall ${Math.random() * 3 + 2}s linear forwards`;
            confetti.style.animationDelay = Math.random() * 2 + 's';
            container.appendChild(confetti);
        }
    }

    var options = {
        "key": "rzp_test_xUS2lH7Q472DYb",
        "amount": <?= $total_amount * 100 ?>,
        "currency": "INR",
        "name": "Krazy Buy",
        "description": "Order Payment",
        "handler": function (response) {
            // Update progress bar to shipping
            document.getElementById('track-progress').style.width = '75%';
            document.querySelectorAll('.track-step .step-icon')[2].classList.add('active');
            
            createConfetti();
            
            setTimeout(function() {
                var form = document.createElement("form");
                form.method = "POST";
                form.action = "/ecommerce/pages/payment-success.php";

                var input = document.createElement("input");
                input.type = "hidden";
                input.name = "payment_id";
                input.value = response.razorpay_payment_id;

                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        },
        "prefill": {
            "name": "<?= $_SESSION['user_name'] ?? 'Customer' ?>",
            "email": "customer@example.com",
            "contact": "9999999999"
        },
        "theme": {
            "color": "#4CAF50"
        },
        "modal": {
            "ondismiss": function () {
                alert("Your order is waiting! Complete your purchase to proceed with shipping.");
            }
        }
    };

    var rzp = new Razorpay(options);
    
    document.getElementById('pay-button').onclick = function (e) {
        e.preventDefault();
        const selected = document.querySelector('input[name="payment_method"]:checked').value;

        if (selected === 'online') {
            rzp.open();
        } else if (selected === 'cod') {
            // Update progress bar to shipping
            document.getElementById('track-progress').style.width = '75%';
            document.querySelectorAll('.track-step .step-icon')[2].classList.add('active');
            
            createConfetti();
            
            setTimeout(function () {
                var form = document.createElement("form");
                form.method = "POST";
                form.action = "/ecommerce/pages/payment-success.php";

                var codInput = document.createElement("input");
                codInput.type = "hidden";
                codInput.name = "cod_order";
                codInput.value = "true";

                form.appendChild(codInput);
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        }
    };
</script>
</body>
</html>