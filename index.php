<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login.php");
    exit();
}

// Logout logic
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: pages/login.php");
    exit();
}

// DB connection
include 'includes/db.php';

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE :search OR description LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM products");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KrazyBuy - Interactive Shopping</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
  /* Base Styles */
  :root {
    --primary: #6c5ce7;
    --primary-light: #a29bfe;
    --secondary: #00b894;
    --accent: #fd79a8;
    --dark: #2d3436;
    --light: #f5f6fa;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
    color: var(--dark);
    min-height: 100vh;
    overflow-x: hidden;
    transition: background 0.5s ease;
  }

  /* Theme System */
  body.theme-ocean {
    --primary: #6c5ce7;
    --primary-light: #a29bfe;
    --secondary: #00b894;
    --accent: #fd79a8;
    --dark: #2d3436;
    --light: #f5f6fa;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    
    background: linear-gradient(135deg, #f8f9fa 0%, #e6f9ff 100%);
  }

  body.theme-earthy {
    --primary: #8a7cff;
    --primary-light: #b8b2ff;
    --secondary: #74b49b;
    --accent: #ff9a76;
    --dark: #3a3845;
    --light: #f9f8eb;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    
    background: linear-gradient(135deg, #f9f8eb 0%, #e8f3ef 100%);
  }

  body.theme-sunset {
    --primary: #ff7675;
    --primary-light: #ff9a8b;
    --secondary: #fdcb6e;
    --accent: #a37cf0;
    --dark: #3d3d3d;
    --light: #fff4e6;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    
    background: linear-gradient(135deg, #fff4e6 0%, #ffebee 50%, #fff8e6 100%);
  }

  body.theme-forest {
    --primary: #6a89cc;
    --primary-light: #82ccdd;
    --secondary: #78e08f;
    --accent: #f8c291;
    --dark: #1e272e;
    --light: #f7f1e3;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    
    background: linear-gradient(135deg, #f7f1e3 0%, #e4f2f0 100%);
  }

  body.theme-royal {
    --primary: #706fd3;
    --primary-light: #aaa7ff;
    --secondary: #33d9b2;
    --accent: #ff793f;
    --dark: #2c2c54;
    --light: #f7f1e3;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    
    background: linear-gradient(135deg, #f7f1e3 0%, #eae6ff 100%);
  }

  /* Floating bubbles background */
  .bubbles {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
    top: 0;
    left: 0;
  }

  .bubble {
    position: absolute;
    bottom: -100px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    animation: float 15s infinite ease-in;
  }

  @keyframes float {
    0% {
      transform: translateY(0) rotate(0deg);
      opacity: 1;
      bottom: -100px;
    }
    100% {
      transform: translateY(-100vh) rotate(360deg);
      opacity: 0;
      bottom: 100%;
    }
  }

  /* Header with glass morphism effect */
  header {
    background: rgba(44, 44, 84, 0.85);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    position: fixed;
    width: 100%;
    top: 0;
    z-index: 1000;
    transition: all 0.3s ease;
  }

  header.scrolled {
    padding: 15px 40px;
    background: rgba(44, 44, 84, 0.95);
  }

  .logo {
    font-family: 'Montserrat', sans-serif;
    font-size: 26px;
    color: white;
    font-weight: bold;
    letter-spacing: 1px;
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 2px 10px rgba(108, 92, 231, 0.3);
    transition: all 0.3s ease;
  }

  header.scrolled .logo {
    font-size: 24px;
  }

  /* Navigation */
  nav {
    display: flex;
    align-items: center;
    gap: 25px;
  }

  nav a, .profile-dropdown {
    color: white;
    text-decoration: none;
    font-weight: 500;
    font-size: 15px;
    cursor: pointer;
    position: relative;
    padding: 8px 0;
  }

  nav a::after, .profile-dropdown::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--accent);
    transition: width 0.3s ease;
  }

  nav a:hover::after, .profile-dropdown:hover::after {
    width: 100%;
  }

  nav i {
    margin-right: 8px;
    font-size: 16px;
  }

  /* Profile dropdown */
  .profile-dropdown {
    position: relative;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    top: 120%;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    min-width: 200px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    z-index: 999;
    overflow: hidden;
    transform-origin: top right;
    transform: scale(0.8);
    opacity: 0;
    transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  .dropdown-content.show {
    display: block;
    transform: scale(1);
    opacity: 1;
  }

  .dropdown-content a,
  .dropdown-content form button {
    padding: 12px 20px;
    display: block;
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    font-size: 14px;
    color: var(--dark);
    font-family: 'Poppins';
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
  }

  .dropdown-content a::before,
  .dropdown-content form button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(108, 92, 231, 0.1), transparent);
    transition: all 0.5s ease;
  }

  .dropdown-content a:hover,
  .dropdown-content form button:hover {
    background-color: rgba(108, 92, 231, 0.05);
    padding-left: 25px;
  }

  .dropdown-content a:hover::before,
  .dropdown-content form button:hover::before {
    left: 100%;
  }

  .dropdown-content i {
    width: 20px;
    text-align: center;
    margin-right: 10px;
  }

  /* Search bar */
  .search-container {
    display: flex;
    justify-content: center;
    margin: 120px auto 40px;
    max-width: 700px;
    position: relative;
    z-index: 10;
    animation: fadeInUp 0.8s ease-out;
  }

  .search-input {
    flex: 1;
    padding: 15px 25px;
    border: none;
    border-radius: 30px 0 0 30px;
    font-size: 16px;
    outline: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    transition: all 0.3s ease;
  }

  .search-input:focus {
    box-shadow: 0 10px 30px rgba(108, 92, 231, 0.2);
  }

  .search-button {
    padding: 15px 30px;
    background: var(--gradient);
    color: white;
    border: none;
    border-radius: 0 30px 30px 0;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(108, 92, 231, 0.4);
  }

  .search-button:hover {
    transform: translateX(2px);
    box-shadow: 0 6px 20px rgba(108, 92, 231, 0.5);
  }

  /* Main content */
  main {
    padding: 30px;
    max-width: 1400px;
    margin: auto;
    position: relative;
    z-index: 5;
  }

  h2 {
    margin-bottom: 30px;
    font-size: 2.2rem;
    color: var(--dark);
    text-align: center;
    position: relative;
    display: inline-block;
    left: 50%;
    transform: translateX(-50%);
  }

  h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 60%;
    height: 4px;
    background: var(--gradient);
    border-radius: 2px;
    left: 20%;
  }

  /* Product grid */
  .product-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
    perspective: 1000px;
  }

  .product {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    z-index: 1;
    transform-style: preserve-3d;
  }

  .product::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--gradient);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: -1;
  }

  .product:hover {
    transform: translateY(-10px) scale(1.03) rotateY(5deg) rotateX(5deg);
    box-shadow: 0 25px 50px rgba(108, 92, 231, 0.3);
  }

  .product:hover::before {
    opacity: 0.05;
  }

  .product-link {
    text-decoration: none;
    color: inherit;
  }

  .product-image-container {
    height: 180px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.5s ease;
  }

  .product:hover .product-image {
    transform: scale(1.1);
  }

  .product h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: var(--dark);
    transition: color 0.3s ease;
  }

  .product:hover h3 {
    color: var(--primary);
  }

  .product-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 15px;
    transition: all 0.3s ease;
  }

  .product:hover .product-price {
    transform: scale(1.1);
  }

  /* Rating stars */
  .rating {
    margin: 15px 0;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
  }

  .rating-stars {
    color: #f9ca24;
    font-size: 18px;
    display: flex;
    position: relative;
  }

  .rating-stars i {
    width: 18px;
  }

  .rating-count {
    font-size: 14px;
    color: #868e96;
    margin-left: 5px;
  }

  /* Floating action button */
  .floating-cart {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: var(--gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    box-shadow: 0 10px 30px rgba(108, 92, 231, 0.5);
    cursor: pointer;
    z-index: 100;
    transition: all 0.3s ease;
    animation: pulse 2s infinite;
  }

  .floating-cart:hover {
    transform: scale(1.1) rotate(10deg);
    box-shadow: 0 15px 40px rgba(108, 92, 231, 0.7);
    animation: none;
  }

  .cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--accent);
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
  }

  /* Footer with wave effect */
  footer {
    text-align: center;
    padding: 60px 25px 25px;
    background: var(--dark);
    color: white;
    margin-top: 80px;
    position: relative;
  }

  footer::before {
    content: '';
    position: absolute;
    top: -60px;
    left: 0;
    width: 100%;
    height: 60px;
    background: url("data:image/svg+xml,%3Csvg viewBox='0 0 1200 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z' fill='%232d3436' opacity='.25'/%3E%3Cpath d='M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z' fill='%232d3436' opacity='.5'/%3E%3Cpath d='M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z' fill='%232d3436'/%3E%3C/svg%3E");
    background-size: cover;
    background-repeat: no-repeat;
  }

  .footer-content {
    max-width: 800px;
    margin: 0 auto;
  }

  .social-links {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px 0;
  }

  .social-links a {
    color: white;
    font-size: 20px;
    transition: all 0.3s ease;
  }

  .social-links a:hover {
    color: var(--accent);
    transform: translateY(-5px);
  }

  .copyright {
    font-size: 14px;
    opacity: 0.8;
  }

  /* Empty state */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    grid-column: 1 / -1;
  }

  .empty-state img {
    max-width: 300px;
    margin-bottom: 30px;
    opacity: 0.8;
  }

  .empty-state h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: var(--dark);
  }

  .empty-state p {
    color: #868e96;
    margin-bottom: 25px;
  }

  /* Theme Picker */
  .theme-picker {
    position: fixed;
    bottom: 100px;
    right: 30px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .theme-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid white;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
  }

  .theme-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
  }

  .theme-btn i {
    opacity: 0.8;
    transition: opacity 0.3s ease;
  }

  .theme-btn:hover i {
    opacity: 1;
  }

  .theme-btn[data-theme="ocean"] { background: linear-gradient(135deg, #6c5ce7, #00b894); }
  .theme-btn[data-theme="earthy"] { background: linear-gradient(135deg, #8a7cff, #74b49b); }
  .theme-btn[data-theme="sunset"] { background: linear-gradient(135deg, #ff7675, #fdcb6e); }
  .theme-btn[data-theme="forest"] { background: linear-gradient(135deg, #6a89cc, #78e08f); }
  .theme-btn[data-theme="royal"] { background: linear-gradient(135deg, #706fd3, #33d9b2); }

  /* Responsive design */
  @media (max-width: 1200px) {
    .product-list {
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 25px;
    }
  }

  @media (max-width: 992px) {
    header {
      padding: 15px 25px;
    }
    
    nav {
      position: fixed;
      top: 70px;
      right: -100%;
      width: 280px;
      height: calc(100vh - 70px);
      background: rgba(44, 44, 84, 0.98);
      backdrop-filter: blur(15px);
      flex-direction: column;
      align-items: flex-start;
      padding: 30px;
      gap: 20px;
      transition: right 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      z-index: 999;
      box-shadow: -10px 0 30px rgba(0,0,0,0.2);
    }
    
    nav.active {
      right: 0;
    }
    
    .hamburger {
      display: flex;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      z-index: 1000;
    }
    
    .hamburger span {
      display: block;
      width: 25px;
      height: 3px;
      background: white;
      border-radius: 3px;
      transition: all 0.3s ease;
    }
    
    .hamburger.active span:nth-child(1) {
      transform: translateY(8px) rotate(45deg);
    }
    
    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }
    
    .hamburger.active span:nth-child(3) {
      transform: translateY(-8px) rotate(-45deg);
    }
    
    .profile-dropdown .dropdown-content {
      position: relative;
      top: 0;
      right: 0;
      width: 100%;
      margin-top: 15px;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
    }
    
    .dropdown-content a,
    .dropdown-content form button {
      color: white;
    }
    
    .search-container {
      margin: 90px 20px 25px;
    }
    
    .theme-picker {
      bottom: 90px;
      right: 20px;
    }
  }

  @media (max-width: 768px) {
    .product {
      padding: 20px;
      border-radius: 14px;
    }
    
    .product-image-container {
      height: 160px;
    }
    
    h2 {
      font-size: 1.8rem;
    }
    
    .search-input {
      padding: 14px 20px;
      font-size: 15px;
    }
    
    .search-button {
      padding: 14px 25px;
      font-size: 15px;
    }
    
    .floating-cart {
      width: 55px;
      height: 55px;
      font-size: 22px;
      bottom: 25px;
      right: 25px;
    }
    
    .theme-btn {
      width: 36px;
      height: 36px;
      font-size: 16px;
    }
  }

  @media (max-width: 576px) {
    .product-list {
      grid-template-columns: 1fr;
    }
    
    .product {
      flex-direction: column;
      padding: 25px;
      gap: 20px;
      text-align: center;
    }
    
    .product-image-container {
      width: 100%;
      height: 200px;
    }
    
    .search-container {
      margin: 90px 20px 30px;
    }
    
    .search-form {
      flex-direction: column;
    }
    
    .search-input {
      border-radius: 30px;
      margin-bottom: 10px;
    }
    
    .search-button {
      border-radius: 30px;
      width: 100%;
    }
    
    header {
      padding: 12px 15px;
    }
    
    .logo {
      font-size: 22px;
    }
    
    .floating-cart {
      width: 50px;
      height: 50px;
      font-size: 20px;
      bottom: 20px;
      right: 20px;
    }
    
    /* Floating animation */
    .floating-cart {
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-10px) rotate(5deg); }
    }
  }

  /* Dark mode support */
  @media (prefers-color-scheme: dark) {
    body {
      background-color: #121212;
      color: #e0e0e0;
    }
    
    .product {
      background: rgba(30, 30, 30, 0.85);
      color: #e0e0e0;
    }
    
    .product h3 {
      color: #ffffff;
    }
    
    .search-input {
      background: rgba(30, 30, 30, 0.8);
      color: #ffffff;
    }
    
    .empty-state h3 {
      color: #ffffff;
    }
    
    .empty-state p {
      color: #aaaaaa;
    }
    
    .rating-count {
      color: #aaaaaa;
    }
  }

  /* Animation classes */
  .animate-delay-1 { animation-delay: 0.1s; }
  .animate-delay-2 { animation-delay: 0.2s; }
  .animate-delay-3 { animation-delay: 0.3s; }
  .animate-delay-4 { animation-delay: 0.4s; }
  .animate-delay-5 { animation-delay: 0.5s; }
</style>
</head>
<body class="theme-ocean">
  <!-- Floating bubbles background -->
  <div class="bubbles" id="bubbles"></div>

  <!-- Header with glass morphism effect -->
  <header id="mainHeader">
    <div class="logo">KrazyBuy</div>
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <nav>
      <a href="pages/wishlist.php"><i class="fa-regular fa-heart"></i> Wishlist</a>
      <a href="pages/cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      
      <div class="profile-dropdown" onclick="toggleDropdown()">
        <i class="fa-regular fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
        <div class="dropdown-content" id="dropdownContent">
          <a href="pages/my-orders.php"><i class="fas fa-box-open"></i> My Orders</a>
          <a href="pages/wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
          <a href="pages/address.php"><i class="fas fa-home"></i> Address</a>
          <a href="pages/settings.php"><i class="fas fa-cog"></i> Settings</a>
          <form method="POST">
            <button type="submit" name="logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
          </form>
        </div>
      </div>
    </nav>
  </header>

  <!-- Theme Picker -->
  <div class="theme-picker">
    <div class="theme-btn" data-theme="ocean" title="Ocean Theme">
      <i class="fas fa-water"></i>
    </div>
    <div class="theme-btn" data-theme="earthy" title="Earthy Theme">
      <i class="fas fa-leaf"></i>
    </div>
    <div class="theme-btn" data-theme="sunset" title="Sunset Theme">
      <i class="fas fa-sun"></i>
    </div>
    <div class="theme-btn" data-theme="forest" title="Forest Theme">
      <i class="fas fa-tree"></i>
    </div>
    <div class="theme-btn" data-theme="royal" title="Royal Theme">
      <i class="fas fa-crown"></i>
    </div>
  </div>

  <!-- Floating search bar -->
  <div class="search-container animate__animated animate__fadeInUp">
    <form method="GET" action="" class="search-form">
      <input type="text" name="search" class="search-input" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="search-button"><i class="fas fa-search"></i> Search</button>
    </form>
  </div>

  <!-- Main content -->
  <main>
    <h2 class="animate__animated animate__fadeIn">Featured Products</h2>
    <div class="product-list">
      <?php if (empty($products)) : ?>
        <div class="empty-state animate__animated animate__fadeIn">
          <img src="https://cdn.dribbble.com/users/204955/screenshots/4930541/media/75b5b12ee3a9a2451dfa7d7d7b5774b7.png" alt="No products found">
          <h3>No products found</h3>
          <p>Try adjusting your search or filter to find what you're looking for.</p>
          <a href="?" class="search-button">Show All Products</a>
        </div>
      <?php else : ?>
        <?php foreach ($products as $index => $product) : ?>
          <div class="product animate__animated animate__fadeInUp animate-delay-<?= ($index % 5) + 1 ?>">
            <a href="pages/product_details.php?id=<?= $product['id'] ?>" class="product-link">
              <div class="product-image-container">
                <?php if (!empty($product['image'])) : ?>
                  <img src="images/<?= htmlspecialchars($product['image']) ?>" class="product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                <?php else : ?>
                  <img src="https://via.placeholder.com/300x200?text=No+Image" class="product-image" alt="No image available">
                <?php endif; ?>
              </div>
              <h3><?= htmlspecialchars($product['name']) ?></h3>
              <div class="product-price">₹<?= number_format($product['price'], 2) ?></div>
              
              <!-- 5-star rating system -->
              <div class="rating">
                <div class="rating-stars">
                  <?php 
                  $rating = isset($product['rating']) ? min(5, max(0, floatval($product['rating']))) : 0;
                  $fullStars = floor($rating);
                  $hasHalfStar = ($rating - $fullStars) >= 0.5;
                  $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
                  ?>
                  
                  <?php for ($i = 0; $i < $fullStars; $i++): ?>
                    <i class="fas fa-star"></i>
                  <?php endfor; ?>
                  
                  <?php if ($hasHalfStar): ?>
                    <i class="fas fa-star-half-alt"></i>
                  <?php endif; ?>
                  
                  <?php for ($i = 0; $i < $emptyStars; $i++): ?>
                    <i class="far fa-star"></i>
                  <?php endfor; ?>
                </div>
                <span class="rating-count">(<?= isset($product['review_count']) ? $product['review_count'] : rand(10, 100) ?>)</span>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>

  <!-- Floating cart button -->
  <a href="pages/cart.php" class="floating-cart animate__animated animate__bounceIn">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-count">3</span>
  </a>

  <!-- Footer with wave effect -->
  <footer>
    <div class="footer-content">
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-pinterest"></i></a>
      </div>
      <p class="copyright">&copy; <?= date('Y') ?> KrazyBuy. All rights reserved.</p>
    </div>
  </footer>

  <!-- JavaScript -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Header scroll effect
    window.addEventListener('scroll', function() {
      const header = document.getElementById('mainHeader');
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    // Dropdown toggle
    function toggleDropdown() {
      document.getElementById("dropdownContent").classList.toggle("show");
    }

    // Hamburger menu toggle
    document.getElementById('hamburger').addEventListener('click', function() {
      this.classList.toggle('active');
      document.querySelector('nav').classList.toggle('active');
    });

    // Close dropdown when clicking outside
    window.onclick = function(e) {
      if (!e.target.closest('.profile-dropdown')) {
        const dropdown = document.getElementById("dropdownContent");
        if (dropdown && dropdown.classList.contains('show')) {
          dropdown.classList.remove('show');
        }
      }
      
      // Close mobile menu when clicking outside
      if (!e.target.closest('nav') && !e.target.closest('.hamburger')) {
        document.querySelector('nav').classList.remove('active');
        document.getElementById('hamburger').classList.remove('active');
      }
    }

    // Create floating bubbles
    function createBubbles() {
      const bubblesContainer = document.getElementById('bubbles');
      const bubbleCount = 20;
      
      for (let i = 0; i < bubbleCount; i++) {
        const bubble = document.createElement('div');
        bubble.classList.add('bubble');
        
        // Random size between 20px and 100px
        const size = Math.random() * 80 + 20;
        bubble.style.width = `${size}px`;
        bubble.style.height = `${size}px`;
        
        // Random position
        bubble.style.left = `${Math.random() * 100}%`;
        
        // Random animation duration between 10s and 20s
        const duration = Math.random() * 10 + 10;
        bubble.style.animationDuration = `${duration}s`;
        
        // Random delay
        bubble.style.animationDelay = `${Math.random() * 5}s`;
        
        bubblesContainer.appendChild(bubble);
      }
    }

    // Theme Switching
    document.querySelectorAll('.theme-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const theme = this.getAttribute('data-theme');
        document.body.className = '';
        document.body.classList.add(`theme-${theme}`);
        
        // Store theme preference
        localStorage.setItem('selectedTheme', theme);
      });
    });

    // Initialize bubbles when page loads
    document.addEventListener('DOMContentLoaded', function() {
      createBubbles();
      
      // Load saved theme
      const savedTheme = localStorage.getItem('selectedTheme') || 'ocean';
      document.body.classList.add(`theme-${savedTheme}`);
      
      // Animate product cards on scroll
      const animateOnScroll = function() {
        const products = document.querySelectorAll('.product');
        const windowHeight = window.innerHeight;
        
        products.forEach(product => {
          const productPosition = product.getBoundingClientRect().top;
          const animationPoint = 150;
          
          if (productPosition < windowHeight - animationPoint) {
            product.classList.add('animate__fadeInUp');
          }
        });
      };
      
      // Run once on load
      animateOnScroll();
      
      // Then run on scroll
      window.addEventListener('scroll', animateOnScroll);
    });

    // 3D tilt effect for product cards
    document.querySelectorAll('.product').forEach(product => {
      product.addEventListener('mousemove', (e) => {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
        product.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
      });

      product.addEventListener('mouseenter', () => {
        product.style.transition = 'all 0.1s ease';
      });

      product.addEventListener('mouseleave', () => {
        product.style.transition = 'all 0.5s ease';
        product.style.transform = 'rotateY(0deg) rotateX(0deg)';
      });
    });
  </script>
</body>
</html>