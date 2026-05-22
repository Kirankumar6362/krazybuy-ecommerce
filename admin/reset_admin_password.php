<?php
include '../includes/db.php';

$email = 'kiransarjun00@gmail.com';
$plainPassword = 'admin123'; // Change to your desired password
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

// Update password in DB
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->execute([$hashedPassword, $email]);

echo "✅ Admin password reset to: $plainPassword (hashed)";
?>
