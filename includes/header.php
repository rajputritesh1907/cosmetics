<?php
session_start();
include 'includes/data.php';

// Calculate Cart Count
$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BargainOnDeal - Buy Cosmetics, Beauty Products Online</title>
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Top Notification/App Banner (Optional) -->
<div class="top-bar" style="background:#f3f4f5; font-size: 12px; padding: 8px 0;">
    <div class="container d-flex justify-between align-center">
        <div class="top-left">
            <span style="font-weight:600; color: #fc2779;">SPOOKY SALE! UP TO 50% OFF</span>
        </div>
        <div class="top-right d-flex gap-10">
            <a href="#" class="d-flex align-center"><i class="ri-smartphone-line"></i> Get App</a>
            <span style="margin: 0 10px;">|</span>
            <a href="#"><i class="ri-map-pin-line"></i> Store & Events</a>
            <span style="margin: 0 10px;">|</span>
            <a href="#"><i class="ri-question-line"></i> Help</a>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container d-flex align-center justify-between" style="height: 70px;">
        <!-- Logo -->
        <div class="logo">
            <a href="index.php" style="font-size: 24px; font-weight: 800; color: var(--primary-pink); letter-spacing: -1px; text-transform: uppercase;">BargainOnDeal</a>
        </div>

        <!-- Navigation (Categories) -->
        <nav class="desktop-nav">
            <ul class="d-flex" style="gap: 20px; font-weight: 600; font-size: 14px; text-transform: uppercase; color: var(--text-muted);">
                <li><a href="#">Categories</a></li>
                <li><a href="#">Brands</a></li>
                <li><a href="#">Luxe</a></li>
                <li><a href="#">Nykaa Fashion</a></li>
                <li><a href="#">Beauty Advice</a></li>
            </ul>
        </nav>

        <!-- Search Bar -->
        <div class="search-bar-container" style="flex-grow: 1; max-width: 300px; margin: 0 20px; position: relative;">
            <form action="products.php" method="GET">
                <div class="search-box d-flex align-center" style="background: #f3f3f3; padding: 8px 12px; border-radius: 4px; border: 1px solid transparent;">
                    <i class="ri-search-line" style="color: #999;"></i>
                    <input type="text" name="q" placeholder="Search on Nykaa" style="border: none; background: transparent; outline: none; padding-left: 10px; width: 100%; font-size: 14px;">
                </div>
            </form>
        </div>

        <!-- Right Icons -->
        <div class="header-actions d-flex align-center" style="gap: 15px;">
            <a href="login.php" class="btn-icon d-flex align-center" style="font-size: 14px; font-weight: 600; text-decoration: none;">
                <i class="ri-user-line" style="margin-right: 5px;"></i> 
                <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Account' ?>
            </a>
            <button class="btn-icon" onclick="location.href='wishlist.php'" title="Wishlist">
                <i class="ri-heart-line"></i>
            </button>
            <a href="cart.php" class="btn-icon" style="position: relative;">
                <i class="ri-shopping-bag-line"></i>
                <?php if($cart_count > 0): ?>
                <span style="position: absolute; top: 0; right: 0; background: #fc2779; color: white; font-size: 10px; width: 16px; height: 16px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
    
    <!-- Secondary Styling Bar -->
    <div class="category-border" style="border-bottom: 1px solid #e1e1e1;"></div>
    
    <!-- Mega Menu Category Strip (Secondary Nav) -->
    <div class="sub-nav" style="background: white; border-bottom: 1px solid #e1e1e1;">
        <div class="container">
            <ul class="d-flex justify-center" style="gap: 25px; padding: 12px 0; font-size: 13px; color: var(--text-muted); padding-bottom: 12px;">
                <li><a href="#">Makeup</a></li>
                <li><a href="#">Skin</a></li>
                <li><a href="#">Hair</a></li>
                <li><a href="#">Appliances</a></li>
                <li><a href="#">Bath & Body</a></li>
                <li><a href="#">Natural</a></li>
                <li><a href="#">Mom & Baby</a></li>
                <li><a href="#">Health & Wellness</a></li>
                <li><a href="#">Men</a></li>
                <li><a href="#">Fragrance</a></li>
                <li><a href="#">Pop Up</a></li>
            </ul>
        </div>
    </div>
</header>
