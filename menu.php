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
    <title>Menu - Recipe Manager</title>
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
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/chatbot.css">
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
                                <li><a href="about.php">About</a></li>
                                <li><a href="menu.php" class="active-menu">Menu</a></li>
                                <li><a href="Calc.html">Calc</a></li>
                                <li><a href="blog.php">Blog</a></li>
                                <li><a href="#contact">Contact</a></li>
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
                                <span class="cart-number">0</span>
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

    <section style="background-image: url(assets/images/menu-bg.png);"
                class="our-menu section bg-light repeat-img" id="menu">
                <div class="sec-wp">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="sec-title text-center mb-5">
                                    <p class="sec-sub-title mb-3">our menu</p>
                                    <h2 class="h2-title">wake up early, <span>eat fresh & healthy</span></h2>
                                    <div class="sec-title-shape mb-4">
                                        <img src="assets/images/title-shape.svg" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="menu-tab-wp">
                            <div class="row">
                                <div class="col-lg-12 m-auto">
                                    <div class="menu-tab text-center">
                                        <ul class="filters">
                                            <div class="filter-active"></div>
                                            <li class="filter" data-filter=".all, .breakfast, .lunch, .dinner">
                                                <img src="assets/images/menu-1.png" alt="">
                                                All
                                            </li>
                                            <li class="filter" data-filter=".breakfast">
                                                <img src="assets/images/menu-2.png" alt="">
                                                Breakfast
                                            </li>
                                            <li class="filter" data-filter=".lunch">
                                                <img src="assets/images/menu-3.png" alt="">
                                                Lunch
                                            </li>
                                            <li class="filter" data-filter=".dinner">
                                                <img src="assets/images/menu-4.png" alt="">
                                                Dinner
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="menu-list-row">
                            <div class="row g-xxl-5 bydefault_show" id="menu-dish">
                                <div class="col-lg-4 col-sm-6 dish-box-wp breakfast" data-cat="breakfast">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/1.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            5
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Fresh Chicken Veggies</h3>
                                            <p>120 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=1" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 499</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="1">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Breakfast Item 2 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp breakfast" data-cat="breakfast">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/4.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.8
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Classic Pancakes</h3>
                                            <p>350 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=4" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 299</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="4">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lunch Item -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp lunch" data-cat="lunch">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/2.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.5
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Grilled Fish with Herbs</h3>
                                            <p>180 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=2" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 699</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="2">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lunch Item 2 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp lunch" data-cat="lunch">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/5.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.9
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Quinoa Buddha Bowl</h3>
                                            <p>280 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=5" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 449</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="5">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dinner Item -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp dinner" data-cat="dinner">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/3.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.8
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Mushroom Risotto</h3>
                                            <p>220 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=3" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 599</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="3">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dinner Item 2 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp dinner" data-cat="dinner">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets/images/dish/6.png" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.7
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Grilled Chicken Steak</h3>
                                            <p>420 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=6" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 649</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="6">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Breakfast Item 3 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp breakfast" data-cat="breakfast">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\7.jpg" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.6
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Avocado Toast</h3>
                                            <p>280 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=7" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 349</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="7">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lunch Item 3 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp lunch" data-cat="lunch">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\8.jpg" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.8
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Mediterranean Salad</h3>
                                            <p>220 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=8" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 399</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="8">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dinner Item 3 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp dinner" data-cat="dinner">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\9.jpg" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.9
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Seafood Pasta</h3>
                                            <p>380 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=9" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 599</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="9">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Breakfast Item 4 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp breakfast" data-cat="breakfast">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\10.jpg" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.7
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">French Toast</h3>
                                            <p>320 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=10" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 329</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="10">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lunch Item 4 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp lunch" data-cat="lunch">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\11.webp" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.8
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Teriyaki Chicken Bowl</h3>
                                            <p>450 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=11" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 549</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="11">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dinner Item 4 -->
                                <div class="col-lg-4 col-sm-6 dish-box-wp dinner" data-cat="dinner">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="assets\images\dish\12.jpg" alt="">
                                        </div>
                                        <div class="dish-rating">
                                            4.9
                                            <i class="uil uil-star"></i>
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title">Beef Steak</h3>
                                            <p>520 calories</p>
                                        </div>
                                        <div class="dish-info">
                                            <ul>
                                                <li style="display: flex; justify-content: space-between; align-items: center;">
                                                    <div>
                                                        <p style="margin: 0;">Type</p>
                                                        <b>Non Veg</b>
                                                    </div>
                                                    <a href="recipe.html?id=12" class="recipe-btn" style="background-color: #ff6600; color: white; border: none; padding: 5px 10px; font-size: 14px; border-radius: 5px; cursor: pointer; text-decoration: none;">View Recipe</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li>
                                                    <b>Rs. 799</b>
                                                </li>
                                                <li>
                                                    <button class="dish-add-btn" data-recipe-id="12">
                                                        <i class="uil uil-plus"></i>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
 
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mixitup/3.3.1/mixitup.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.7.1/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.7.1/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parallax.js/1.5.0/parallax.min.js"></script>
    <script src="assets/js/cart.js"></script>
    <script src="main.js"></script>
</body>
</html>