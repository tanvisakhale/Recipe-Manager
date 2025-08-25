<?php
session_start();
require_once 'config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug database connection
try {
    // Check if tables exist
    $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    error_log("Available tables: " . print_r($tables, true));
    
    // Check recipes table
    $recipes = $conn->query("SELECT COUNT(*) as count FROM recipes")->fetch(PDO::FETCH_ASSOC);
    error_log("Number of recipes: " . $recipes['count']);
    
    // Check cart table structure
    $cartStructure = $conn->query("DESCRIBE cart")->fetchAll(PDO::FETCH_ASSOC);
    error_log("Cart table structure: " . print_r($cartStructure, true));
    
} catch(PDOException $e) {
    error_log("Database check error: " . $e->getMessage());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Debug user session
error_log("User ID: " . $_SESSION['user_id']);

// Get cart count
$cart_count = 0;
try {
    $stmt = $conn->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $cart_count = $result['count'] ?? 0;
    
    // Debug cart count
    error_log("Cart count: " . $cart_count);
} catch(PDOException $e) {
    error_log("Error getting cart count: " . $e->getMessage());
}

// Get cart items for the current user
$user_id = $_SESSION['user_id'];
$sql = "SELECT c.*, r.name, r.image, r.price FROM cart c 
        JOIN recipes r ON c.recipe_id = r.id 
        WHERE c.user_id = ?";
try {
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Debug cart items
    error_log("Number of cart items found: " . count($cart_items));
    error_log("Cart items: " . print_r($cart_items, true));

    // Calculate total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Debug total
    error_log("Cart total: " . $total);
} catch(PDOException $e) {
    // Handle any database errors
    error_log("Database Error: " . $e->getMessage());
    $cart_items = [];
    $total = 0;
}

// Debug final values
error_log("Final cart_items count: " . count($cart_items));
error_log("Final total: " . $total);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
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
                            <form action="#" class="header-search-form for-des">
                                <input type="search" class="form-input" placeholder="Search Here...">
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>
                            <a href="cart.php" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <span class="cart-number"><?php echo $cart_count; ?></span>
                            </a>
                            <div class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="cart-section">
        <div class="container">
            <div class="cart-container">
                <h1 class="cart-title">Shopping Cart</h1>
                
                <?php if (empty($cart_items)): ?>
                    <div class="empty-cart">
                        <i class="uil uil-shopping-cart"></i>
                        <h2>Your cart is empty</h2>
                        <p>Looks like you haven't added any recipes to your cart yet.</p>
                        <a href="menu.php" class="browse-btn">Browse Recipes</a>
                    </div>
                <?php else: ?>
                    <div class="cart-content">
                        <div class="cart-items">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="cart-item">
                                    <div class="cart-item-image">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    </div>
                                    <div class="cart-item-details">
                                        <h3 class="cart-item-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <div class="cart-item-price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                                        <div class="cart-item-controls">
                                            <div class="quantity-controls">
                                                <button class="quantity-btn minus" data-recipe-id="<?php echo $item['recipe_id']; ?>">
                                                    <i class="uil uil-minus"></i>
                                                </button>
                                                <span class="quantity"><?php echo $item['quantity']; ?></span>
                                                <button class="quantity-btn plus" data-recipe-id="<?php echo $item['recipe_id']; ?>">
                                                    <i class="uil uil-plus"></i>
                                                </button>
                                            </div>
                                            <button class="remove-btn" data-recipe-id="<?php echo $item['recipe_id']; ?>">
                                                <i class="uil uil-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="cart-item-subtotal">
                                        Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="cart-summary">
                            <h3>Order Summary</h3>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>Rs. <?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery Fee</span>
                                <span>Rs. 50.00</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>Rs. <?php echo number_format($total + 50, 2); ?></span>
                            </div>
                            <a href="checkout.php" class="checkout-btn">
                                Proceed to Checkout
                                <i class="uil uil-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="assets/js/cart.js"></script>
</body>
</html> 