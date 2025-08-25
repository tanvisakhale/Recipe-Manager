<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']) && isset($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Recipe Manager</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- for swiper slider  -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!-- fancy box  -->
    <link rel="stylesheet" href="assets/css/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="body-fixed">
    <!-- start of header  -->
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
                        <button class="menu-toggle"><span></span><span></span></button>
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.php" class="active-menu">About</a></li>
                                <li><a href="menu.php">Menu</a></li>
                                <li><a href="Calc.html">Calc</a></li>
                                <li><a href="blog.php">Blog</a></li>
                                
                            </ul>
                        </nav>
                        <div class="header-right">
                            <form action="#" class="header-search-form for-des">
                                <input type="search" class="form-input" placeholder="Search Here...">
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>
                            <a href="javascript:void(0)" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <span class="cart-number">3</span>
                            </a>
                            <?php if ($is_logged_in): ?>
                                <div class="user-profile">
                                    <span class="user-name"> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                                    <a href="logout.php" class="header-btn">
                                        <i class="uil uil-signout"></i>
                                    </a>
                                </div>
                            <?php else: ?>
                                <a href="login.php" class="header-btn">
                                    <i class="uil uil-signin"></i>
                                </a>
                                <a href="signup.php" class="header-btn">
                                    <i class="uil uil-user-plus"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section class="about-section section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="assets/images/about-img.png" alt="About Image">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="sec-title">
                            <p class="sec-sub-title mb-3">About Us</p>
                            <h2 class="h2-title">We Are <span>Food Lovers</span></h2>
                        </div>
                        <p class="about-text">Welcome to our culinary world! We are passionate about bringing you the best recipes and food experiences. Our team of expert chefs and food enthusiasts work tirelessly to create delicious, healthy, and innovative recipes that you'll love.</p>
                        <div class="about-features">
                            <div class="feature-item">
                                <i class="uil uil-check"></i>
                                <span>Fresh Ingredients</span>
                            </div>
                            <div class="feature-item">
                                <i class="uil uil-check"></i>
                                <span>Expert Chefs</span>
                            </div>
                            <div class="feature-item">
                                <i class="uil uil-check"></i>
                                <span>Quality Service</span>
                            </div>
                        </div>
                        <a href="menu.php" class="sec-btn">Explore Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="main.js"></script>
</body>
</html> 