<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    header('Location: menu.php');
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Get order details
try {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        header('Location: menu.php');
        exit();
    }

    // Get order items
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Error getting order details: " . $e->getMessage());
    header('Location: menu.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Recipe Manager</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header Section -->
    <header class="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header-logo">
                        <a href="index.php">
                            <img src="logo.png" width="160" height="36" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="main-navigation">
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.php">About</a></li>
                                <li><a href="menu.php">Menu</a></li>
                                <li><a href="gallery.php">Gallery</a></li>
                                <li><a href="blog.php">Blog</a></li>
                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </nav>
                        <div class="header-right">
                            <div class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="confirmation-section">
        <div class="container">
            <div class="confirmation-content">
                <div class="confirmation-header">
                    <i class="uil uil-check-circle"></i>
                    <h1>Order Confirmed!</h1>
                    <p>Thank you for your order. We'll start preparing your delicious recipes right away!</p>
                </div>

                <div class="order-details">
                    <h2>Order Details</h2>
                    <div class="order-info">
                        <div class="info-row">
                            <span>Order Number:</span>
                            <span>#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <div class="info-row">
                            <span>Order Date:</span>
                            <span><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="info-row">
                            <span>Order Status:</span>
                            <span class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                    </div>

                    <div class="ordered-items">
                        <h3>Ordered Items</h3>
                        <?php foreach ($order_items as $item): ?>
                            <div class="ordered-item">
                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($item['recipe_name']); ?></h4>
                                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div class="item-price">
                                    Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rs. <?php echo number_format($order['total_amount'] - 50, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Fee</span>
                            <span>Rs. 50.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>Rs. <?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="confirmation-actions">
                    <a href="menu.php" class="continue-shopping-btn">
                        <i class="uil uil-shopping-cart"></i>
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 