<?php
// Front-end header/menu partial
include_once(__DIR__ . '/../config/constants.php');

$pageTitle = $pageTitle ?? 'Grab School';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style1.css">
    <link rel="icon" type="image/jpg" href="images/grab.jpg">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="index.php">
                <img src="images/grab.jpg" alt="Logo">
                <span>Grab School</span>
            </a>
            <nav class="nav">
                <a href="index.php" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">Home</a>
                <a href="categories.php" class="<?php echo $activePage === 'categories' ? 'active' : ''; ?>">Categories</a>
                <a href="foods.php" class="<?php echo $activePage === 'foods' ? 'active' : ''; ?>">Foods</a>
                <a href="contact.php" class="<?php echo $activePage === 'contact' ? 'active' : ''; ?>">Contact</a>
            </nav>
            <div class="header-right">
                <a href="admin/login.php" class="admin-link">Admin</a>
                <div class="cart-container">
                    <button class="cart-icon cart-toggle" onclick="toggleCart()" title="Cart">🛒
                        <span class="cart-badge">0</span>
                    </button>
                    <div class="cart-dropdown"></div>
                </div>
            </div>
        </div>
    </header>

