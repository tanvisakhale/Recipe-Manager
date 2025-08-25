<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get cart items and total
$user_id = $_SESSION['user_id'];
$sql = "SELECT c.*, r.name, r.image, r.price FROM cart c 
        JOIN recipes r ON c.recipe_id = r.id 
        WHERE c.user_id = ?";
try {
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate total
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $delivery_fee = 50;
    $total = $subtotal + $delivery_fee;
} catch(PDOException $e) {
    error_log("Error getting cart items: " . $e->getMessage());
    $cart_items = [];
    $subtotal = 0;
    $total = 0;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Start transaction
        $conn->beginTransaction();

        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$user_id, $total]);
        $order_id = $conn->lastInsertId();

        // Add order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, recipe_name, price, quantity) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $stmt->execute([$order_id, $item['name'], $item['price'], $item['quantity']]);
        }

        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);

        // Commit transaction
        $conn->commit();

        // Redirect to order confirmation
        header('Location: order-confirmation.php?order_id=' . $order_id);
        exit();

    } catch(PDOException $e) {
        $conn->rollBack();
        error_log("Error processing order: " . $e->getMessage());
        $error = "There was an error processing your order. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Recipe Manager</title>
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

    <div class="checkout-section">
        <div class="container">
            <!-- Progress Steps -->
            <div class="checkout-progress">
                <div class="progress-steps">
                    <div class="step active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Personal Details</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Payment Method</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Order Summary</div>
                    </div>
                    <div class="progress-line"></div>
                </div>
            </div>

            <div class="checkout-content">
                <form id="checkoutForm" method="POST">
                    <!-- Step 1: Personal Details -->
                    <div class="form-step active" data-step="1">
                        <h2>Personal Details</h2>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Delivery Address</label>
                            <textarea id="address" name="address" class="form-control" placeholder="Enter your full address" required></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="next-btn">Next Step</button>
                        </div>
                    </div>

                    <!-- Step 2: Payment Method -->
                    <div class="form-step" data-step="2">
                        <h2>Payment Method</h2>
                        <div class="payment-options">
                            <div class="payment-card">
                                <div class="card-header">
                                    <div class="card-logos">
                                        <img src="assets/images/card.png" alt="Card">
                                    </div>
                                    <label>
                                        <input type="radio" name="payment_method" value="card" checked>
                                        <span>Credit/Debit Card</span>
                                    </label>
                                </div>
                                <div class="card-form">
                                    <div class="form-group">
                                        <label>Card Number</label>
                                        <input type="text" class="form-control" placeholder="1234 1234 1234 1234">
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Expire Date</label>
                                            <input type="text" class="form-control" placeholder="MM/YY">
                                        </div>
                                        <div class="form-group">
                                            <label>CVC Code</label>
                                            <input type="text" class="form-control" placeholder="123">
                                            <div class="cvv-hint">Last 3 digits on the back of your card</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="payment-card">
                                <div class="card-header">
                                    <div class="card-logos">
                                        <img src="assets/images/gpay.png" alt="Google Pay">
                                    </div>
                                    <label>
                                        <input type="radio" name="payment_method" value="gpay">
                                        <span>Google Pay</span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-card">
                                <div class="card-header">
                                    <div class="card-logos">
                                        <img src="assets/images/cod.png" alt="Cash on Delivery">
                                    </div>
                                    <label>
                                        <input type="radio" name="payment_method" value="cod">
                                        <span>Cash on Delivery</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="back-btn">Back</button>
                            <button type="button" class="next-btn">Next Step</button>
                        </div>
                    </div>

                    <!-- Step 3: Order Summary -->
                    <div class="form-step" data-step="3">
                        <h2>Order Summary</h2>
                        <div class="order-summary">
                            <div class="summary-items">
                                <?php foreach ($cart_items as $item): ?>
                                <div class="summary-item">
                                    <div class="item-info">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div class="item-details">
                                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                            <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                                            <p>Price: Rs.<?php echo number_format($item['price'], 2); ?></p>
                                        </div>
                                    </div>
                                    <div class="item-price">
                                        Rs.<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="summary-totals">
                                <div class="summary-row">
                                    <span>Subtotal</span>
                                    <span>Rs.<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                                <div class="summary-row">
                                    <span>Delivery Fee</span>
                                    <span>Rs.<?php echo number_format($delivery_fee, 2); ?></span>
                                </div>
                                <div class="summary-row total">
                                    <span>Total</span>
                                    <span>Rs.<?php echo number_format($total, 2); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="back-btn" onclick="prevStep()">
                                <i class="uil uil-arrow-left"></i> Back
                            </button>
                            <button type="submit" class="place-order-btn">
                                <i class="uil uil-check-circle"></i> Place Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkoutForm');
            const steps = document.querySelectorAll('.form-step');
            const progressSteps = document.querySelectorAll('.step');
            const progressLine = document.querySelector('.progress-line');
            const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
            const cardForm = document.querySelector('.card-form');
            let currentStep = 1;

            // Show/hide card form based on payment method selection
            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    if (this.value === 'card') {
                        cardForm.style.display = 'block';
                    } else {
                        cardForm.style.display = 'none';
                    }
                });
            });

            // Function to update progress bar
            function updateProgress() {
                const progress = ((currentStep - 1) / (steps.length - 1)) * 100;
                progressLine.style.width = `${progress}%`;
                
                progressSteps.forEach((step, index) => {
                    if (index + 1 <= currentStep) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
            }

            // Function to show step
            function showStep(stepNumber) {
                steps.forEach(step => {
                    if (step.dataset.step == stepNumber) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
                currentStep = stepNumber;
                updateProgress();
            }

            // Next button click handler
            document.querySelectorAll('.next-btn').forEach(button => {
                button.addEventListener('click', function() {
                    if (currentStep < steps.length) {
                        showStep(currentStep + 1);
                    }
                });
            });

            // Back button click handler
            document.querySelectorAll('.back-btn').forEach(button => {
                button.addEventListener('click', function() {
                    if (currentStep > 1) {
                        showStep(currentStep - 1);
                    }
                });
            });

            // Form submission handling
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                // Validate form data
                const formData = new FormData(form);
                
                // Submit the form if validation passes
                if (validateForm()) {
                    form.submit(); // This will submit to the PHP processing logic that redirects to order-confirmation.php
                }
            });

            function validateForm() {
                // Add your validation logic here
                const name = document.getElementById('name').value;
                const phone = document.getElementById('phone').value;
                const address = document.getElementById('address').value;

                if (!name || !phone || !address) {
                    alert('Please fill in all required fields');
                    return false;
                }

                return true;
            }
        });
    </script>
</body>
</html> 