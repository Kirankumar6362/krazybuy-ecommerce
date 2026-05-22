<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";

// Handle form submission
if (isset($_POST['save_address'])) {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $country = $_POST['country'];

    // Check if address already exists
    $check = $conn->prepare("SELECT id FROM addresses WHERE user_id = ?");
    $check->execute([$user_id]);

    if ($check->rowCount() > 0) {
        // Update
        $stmt = $conn->prepare("UPDATE addresses SET full_name=?, phone=?, address_line1=?, address_line2=?, city=?, state=?, pincode=?, country=? WHERE user_id=?");
        $stmt->execute([$full_name, $phone, $address_line1, $address_line2, $city, $state, $pincode, $country, $user_id]);
        $success = "Address updated successfully!";
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO addresses (user_id, full_name, phone, address_line1, address_line2, city, state, pincode, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $full_name, $phone, $address_line1, $address_line2, $city, $state, $pincode, $country]);
        $success = "Address added successfully!";
    }
}

// Fetch address
$stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ?");
$stmt->execute([$user_id]);
$address = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Address</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: #f3f4f6;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 30px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .saved-address {
            background: #f9f9f9;
            padding: 20px;
            border-left: 5px solid #283e51;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .saved-address h3 {
            margin-bottom: 10px;
            color: #283e51;
        }
        label {
            font-weight: 600;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #283e51;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .edit-btn {
            margin-top: 10px;
            background: #007bff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>My Address</h2>
    <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

    <?php if ($address): ?>
    <div class="saved-address" id="addressView">
        <h3>Saved Address:</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($address['full_name']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($address['phone']) ?></p>
        <p><strong>Address:</strong><br>
            <?= htmlspecialchars($address['address_line1']) ?><br>
            <?= htmlspecialchars($address['address_line2']) ?><br>
            <?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?> - <?= htmlspecialchars($address['pincode']) ?><br>
            <?= htmlspecialchars($address['country']) ?>
        </p>
        <button type="button" class="edit-btn" onclick="toggleEdit(true)">✏️ Edit Address</button>
    </div>
    <?php endif; ?>

    <!-- Address Form -->
    <form method="POST" id="addressForm" style="<?= $address ? 'display:none;' : '' ?>">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($address['full_name'] ?? '') ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($address['phone'] ?? '') ?>" required>

        <label>Address Line 1</label>
        <input type="text" name="address_line1" value="<?= htmlspecialchars($address['address_line1'] ?? '') ?>" required>

        <label>Address Line 2</label>
        <input type="text" name="address_line2" value="<?= htmlspecialchars($address['address_line2'] ?? '') ?>">

        <label>City</label>
        <input type="text" name="city" value="<?= htmlspecialchars($address['city'] ?? '') ?>" required>

        <label>State</label>
        <input type="text" name="state" value="<?= htmlspecialchars($address['state'] ?? '') ?>" required>

        <label>Pincode</label>
        <input type="text" name="pincode" value="<?= htmlspecialchars($address['pincode'] ?? '') ?>" required>

        <label>Country</label>
        <input type="text" name="country" value="<?= htmlspecialchars($address['country'] ?? 'India') ?>" required>

        <button type="submit" name="save_address">Save Address</button>
        <?php if ($address): ?>
            <button type="button" onclick="toggleEdit(false)" style="background: #ccc; color: black; margin-left: 10px;">Cancel</button>
        <?php endif; ?>
    </form>
</div>

<script>
    function toggleEdit(showForm) {
        document.getElementById('addressForm').style.display = showForm ? 'block' : 'none';
        document.getElementById('addressView').style.display = showForm ? 'none' : 'block';
    }
</script>
</body>
</html>
