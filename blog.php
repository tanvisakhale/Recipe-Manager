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
    <title>Blog - Recipe Manager</title>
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
                                <li><a href="about.php">About</a></li>
                                <li><a href="menu.php">Menu</a></li>
                                <li><a href="Calc.html">Calc</a></li>
                                <li><a href="blog.php" class="active-menu">Blog</a></li>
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
                            <a href="javascript:void(0)" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <span class="cart-number">3</span>
                            </a>
                            <?php if ($is_logged_in): ?>
                                <div class="user-profile">
                                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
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
    
    <section class="faq-sec section-repeat-img" style="background-image: url(assets/images/faq-bg.png);">
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center mb-5">
                            <p class="sec-sub-title mb-3">faqs</p>
                            <h2 class="h2-title">Frequently <span>asked questions</span></h2>
                            <div class="sec-title-shape mb-4">
                                <img src="assets/images/title-shape.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="faq-row">
                    <div class="faq-box">
                        <h4 class="h4-title">What are the delivery hours?</h4>
                        <p>We deliver from 10:00 AM to 10:00 PM daily. Last orders are accepted 30 minutes before closing time. For special events or large orders, please contact us at least 24 hours in advance.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">How do I get my refund?</h4>
                        <p>Refunds are processed within 3-5 business days after your request is approved. For orders paid online, the amount will be credited back to your original payment method. For COD orders, please contact our customer support.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">How long will it take for food to arrive?</h4>
                        <p>Our standard delivery time is 30-45 minutes, depending on your location and traffic conditions. During peak hours or bad weather, delivery might take slightly longer. You can track your order in real-time through our app.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">Does your restaurant have both veg and non-veg options?</h4>
                        <p>Yes, we offer an extensive menu of both vegetarian and non-vegetarian dishes. Our kitchen maintains strict separation between veg and non-veg preparation areas. All items are clearly marked with green (veg) and red (non-veg) indicators.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">What is the cost of food delivery?</h4>
                        <p>Delivery is free for orders above $25. For orders below $25, a delivery fee of $3.99 applies. Premium members enjoy free delivery on all orders. Additional charges may apply for deliveries beyond our standard service area.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">Who is eligible for premium membership?</h4>
                        <p>Anyone can join our premium membership program for $9.99/month. Benefits include free delivery, exclusive discounts, priority service, early access to special menus, and reward points on every order. Sign up through our app or website.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">Do you cater for special dietary requirements?</h4>
                        <p>Yes, we accommodate various dietary needs including gluten-free, dairy-free, vegan, and low-carb options. Please mention any allergies or dietary restrictions in the order notes, and our chefs will prepare your meal accordingly.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">Can I modify my order after placing it?</h4>
                        <p>Order modifications are possible within 5 minutes of placing your order. After that, please contact our customer support immediately, and we'll try our best to accommodate changes if the preparation hasn't started.</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="h4-title">What payment methods do you accept?</h4>
                        <p>We accept all major credit/debit cards, digital wallets (Apple Pay, Google Pay), PayPal, and cash on delivery. For corporate orders, we also provide invoicing options with prior arrangement.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-pattern bg-light repeat-img" style="background-image: url(assets/images/blog-pattern-bg.png);">
        <section class="blog-sec section" id="blog">
            <div class="sec-wp">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sec-title text-center mb-5">
                                <p class="sec-sub-title mb-3">Our blog</p>
                                <h2 class="h2-title">Latest <span>Publications</span></h2>
                                <div class="sec-title-shape mb-4">
                                    <img src="assets/images/title-shape.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog1.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">Recipes</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> September.15.2021</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=1" class="h4-title">Energy Drink which you can make at home</a>
                                    <p>Discover how to make a refreshing and healthy energy drink using natural ingredients like coconut water, honey, and ginger. Perfect for a morning boost or pre-workout drink.</p>
                                    <a href="blog-post.php?id=1" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog2.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">Healthy Food</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> October.15.2021</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=2" class="h4-title">Fresh Veggie and Rice Combo for Dinner</a>
                                    <p>Learn how to prepare a nutritious and delicious vegetarian dinner with seasonal vegetables and perfectly cooked rice. Includes tips for meal prep and storage.</p>
                                    <a href="blog-post.php?id=2" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog3.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">Fast Food</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> November.15.2021</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=3" class="h4-title">Chicken Burger with Double Nuggets</a>
                                    <p>Master the art of making restaurant-style chicken burgers at home. Complete with crispy nuggets and our special sauce recipe that will wow your guests.</p>
                                    <a href="blog-post.php?id=3" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog4.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">Desserts</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> December.01.2021</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=4" class="h4-title">Chocolate Lava Cake Recipe</a>
                                    <p>Create the perfect chocolate lava cake with a gooey center. This easy-to-follow recipe will help you make this classic dessert in just 30 minutes.</p>
                                    <a href="blog-post.php?id=4" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog5.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">Cooking Tips</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> December.15.2021</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=5" class="h4-title">Essential Kitchen Tools Every Cook Needs</a>
                                    <p>Discover the must-have kitchen tools and equipment that will make your cooking experience easier and more enjoyable. From basic utensils to advanced gadgets.</p>
                                    <a href="blog-post.php?id=5" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="blog-box">
                                <div class="blog-img back-img" style="background-image: url(assets/images/blog/blog6.jpg);">
                                    <div class="blog-overlay">
                                        <div class="blog-category">International</div>
                                    </div>
                                </div>
                                <div class="blog-text">
                                    <div class="blog-meta">
                                        <span class="blog-date"><i class="uil uil-calendar-alt"></i> January.01.2022</span>
                                        <span class="blog-author"><i class="uil uil-user"></i> By Admin</span>
                                    </div>
                                    <a href="blog-post.php?id=6" class="h4-title">Authentic Italian Pasta Recipes</a>
                                    <p>Learn the secrets of making authentic Italian pasta dishes from scratch. Including traditional sauce recipes and pasta-making techniques.</p>
                                    <a href="blog-post.php?id=6" class="sec-btn">Read More <i class="uil uil-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-12 text-center">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item"><a class="page-link" href="#"><i class="uil uil-angle-left"></i></a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#"><i class="uil uil-angle-right"></i></a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- jquery  -->
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <!-- bootstrap -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <!-- fontawesome  -->
    <script src="assets/js/font-awesome.min.js"></script>
    <!-- swiper slider  -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!-- mixitup -- filter  -->
    <script src="assets/js/jquery.mixitup.min.js"></script>
    <!-- fancy box  -->
    <script src="assets/js/jquery.fancybox.min.js"></script>
    <!-- parallax  -->
    <script src="assets/js/parallax.min.js"></script>
    <!-- gsap  -->
    <script src="assets/js/gsap.min.js"></script>
    <!-- scroll trigger  -->
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <!-- scroll to plugin  -->
    <script src="assets/js/ScrollToPlugin.min.js"></script>
    <!-- smooth scroll  -->
    <script src="assets/js/smooth-scroll.js"></script>
    <!-- custom js  -->
    <script src="main.js"></script>
</body>
</html>