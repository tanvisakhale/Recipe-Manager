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
    <title>Blog Post - Recipe Manager</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- fancy box  -->
    <link rel="stylesheet" href="assets/css/jquery.fancybox.min.css">
    <!-- custom css  -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="body-fixed">
    <!-- Header section -->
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

    <div class="blog-post-section section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="blog-post-content" id="blogPostContent">
                        <!-- Content will be loaded dynamically -->
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="blog-sidebar">
                        <div class="sidebar-widget">
                            <h3>Recent Posts</h3>
                            <ul class="recent-posts" id="recentPosts">
                                <!-- Recent posts will be loaded dynamically -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts section -->
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    
    <script>
        // Blog posts data
        const blogPosts = {
            1: {
                category: 'Recipes',
                title: 'Energy Drink which you can make at home',
                date: 'September.15.2021',
                author: 'Admin',
                image: 'assets/images/blog/blog1.jpg',
                content: `
                    <h2>Natural Energy Boost</h2>
                    <p>Start your day with this refreshing and energizing drink that's both healthy and delicious. Made with natural ingredients, this homemade energy drink is a perfect alternative to commercial options.</p>

                    <h3>Ingredients:</h3>
                    <ul>
                        <li>1 cup coconut water</li>
                        <li>1/2 lemon, juiced</li>
                        <li>1 tablespoon honey</li>
                        <li>1/4 teaspoon Himalayan pink salt</li>
                        <li>1/2 inch ginger, grated</li>
                        <li>A pinch of cayenne pepper (optional)</li>
                    </ul>

                    <h3>Instructions:</h3>
                    <ol>
                        <li>In a blender, combine all ingredients</li>
                        <li>Blend until smooth</li>
                        <li>Strain if desired</li>
                        <li>Serve chilled</li>
                    </ol>

                    <h3>Benefits:</h3>
                    <p>This natural energy drink is packed with electrolytes from coconut water, vitamin C from lemon, and natural sugars from honey. The ginger adds anti-inflammatory properties while the pink salt provides essential minerals.</p>`,
                tags: ['#HealthyDrinks', '#NaturalEnergy', '#Homemade']
            },
            2: {
                category: 'Healthy Food',
                title: 'Fresh Veggie and Rice Combo for Dinner',
                date: 'October.15.2021',
                author: 'Admin',
                image: 'assets/images/blog/blog2.jpg',
                content: `
                    <h2>Healthy Dinner Made Easy</h2>
                    <p>Create a nutritious and satisfying dinner with this versatile veggie and rice combination. Perfect for meal prep and easy to customize with your favorite vegetables.</p>

                    <h3>Ingredients:</h3>
                    <ul>
                        <li>2 cups brown rice</li>
                        <li>Mixed seasonal vegetables</li>
                        <li>Olive oil</li>
                        <li>Garlic and herbs</li>
                        <li>Salt and pepper to taste</li>
                    </ul>

                    <h3>Instructions:</h3>
                    <ol>
                        <li>Cook brown rice according to package instructions</li>
                        <li>Sauté vegetables with garlic and herbs</li>
                        <li>Combine rice and vegetables</li>
                        <li>Season to taste</li>
                    </ol>

                    <h3>Storage Tips:</h3>
                    <p>Store in airtight containers in the refrigerator for up to 4 days. Perfect for meal prep and easy reheating.</p>`,
                tags: ['#HealthyEating', '#MealPrep', '#VegetarianDinner']
            },
            3: {
                category: 'Fast Food',
                title: 'Chicken Burger with Double Nuggets',
                date: 'November.15.2021',
                author: 'Admin',
                image: 'assets/images/blog/blog3.jpg',
                content: `
                    <h2>Restaurant-Style Burger at Home</h2>
                    <p>Learn how to make the perfect chicken burger with crispy nuggets that rivals your favorite fast-food joint. Complete with our special sauce recipe!</p>

                    <h3>Ingredients:</h3>
                    <ul>
                        <li>Ground chicken for patties</li>
                        <li>Chicken breast for nuggets</li>
                        <li>Special seasoning blend</li>
                        <li>Fresh burger buns</li>
                        <li>Lettuce, tomato, onion</li>
                    </ul>

                    <h3>Special Sauce Recipe:</h3>
                    <ul>
                        <li>Mayonnaise</li>
                        <li>Pickle relish</li>
                        <li>Secret spice blend</li>
                    </ul>

                    <h3>Assembly Instructions:</h3>
                    <ol>
                        <li>Toast the buns</li>
                        <li>Layer with sauce</li>
                        <li>Add patty and nuggets</li>
                        <li>Top with fresh vegetables</li>
                    </ol>`,
                tags: ['#Burger', '#Homemade', '#ComfortFood']
            },
            4: {
                category: 'Desserts',
                title: 'Chocolate Lava Cake Recipe',
                date: 'December.01.2021',
                author: 'Admin',
                image: 'assets/images/blog/blog4.jpg',
                content: `
                    <h2>Perfect Molten Chocolate Cake</h2>
                    <p>Create restaurant-quality chocolate lava cakes at home with this foolproof recipe. Ready in just 30 minutes!</p>

                    <h3>Ingredients:</h3>
                    <ul>
                        <li>Dark chocolate</li>
                        <li>Butter</li>
                        <li>Eggs</li>
                        <li>Sugar</li>
                        <li>Flour</li>
                    </ul>

                    <h3>Instructions:</h3>
                    <ol>
                        <li>Melt chocolate and butter</li>
                        <li>Mix wet and dry ingredients</li>
                        <li>Bake for exactly 12 minutes</li>
                        <li>Serve immediately</li>
                    </ol>

                    <h3>Pro Tips:</h3>
                    <p>Don't overbake! The center should be slightly jiggly when done. Serve with vanilla ice cream for the perfect contrast.</p>`,
                tags: ['#Dessert', '#Chocolate', '#BakingTips']
            },
            5: {
                category: 'Cooking Tips',
                title: 'Essential Kitchen Tools Every Cook Needs',
                date: 'December.15.2021',
                author: 'Admin',
                image: 'assets/images/blog/blog5.jpg',
                content: `
                    <h2>Must-Have Kitchen Equipment</h2>
                    <p>Discover the essential tools that will make your cooking experience more enjoyable and efficient.</p>

                    <h3>Basic Tools:</h3>
                    <ul>
                        <li>Quality chef's knife</li>
                        <li>Cutting boards</li>
                        <li>Measuring tools</li>
                        <li>Mixing bowls</li>
                    </ul>

                    <h3>Advanced Equipment:</h3>
                    <ul>
                        <li>Stand mixer</li>
                        <li>Food processor</li>
                        <li>Instant-read thermometer</li>
                    </ul>

                    <h3>Care Instructions:</h3>
                    <p>Learn how to maintain your kitchen tools for long-lasting use and optimal performance.</p>`,
                tags: ['#KitchenEssentials', '#CookingTips', '#KitchenTools']
            },
            6: {
                category: 'International',
                title: 'Authentic Italian Pasta Recipes',
                date: 'January.01.2022',
                author: 'Admin',
                image: 'assets/images/blog/blog6.jpg',
                content: `
                    <h2>Classic Italian Pasta Making</h2>
                    <p>Master the art of making authentic Italian pasta from scratch, complete with traditional sauce recipes.</p>

                    <h3>Basic Pasta Dough:</h3>
                    <ul>
                        <li>00 flour</li>
                        <li>Eggs</li>
                        <li>Salt</li>
                        <li>Olive oil</li>
                    </ul>

                    <h3>Traditional Sauces:</h3>
                    <ul>
                        <li>Classic Marinara</li>
                        <li>Alfredo</li>
                        <li>Pesto</li>
                    </ul>

                    <h3>Techniques:</h3>
                    <p>Learn the traditional methods of pasta making, from kneading to rolling and cutting.</p>`,
                tags: ['#ItalianCuisine', '#PastaMaking', '#TraditionalRecipes']
            }
        };

        // Function to load blog post content
        function loadBlogPost(postId) {
            const post = blogPosts[postId];
            if (!post) return;

            const blogPostContent = document.getElementById('blogPostContent');
            const recentPosts = document.getElementById('recentPosts');

            // Update blog post content
            blogPostContent.innerHTML = `
                <div class="blog-post-header">
                    <div class="post-meta">
                        <span class="post-category">${post.category}</span>
                        <span class="post-date"><i class="uil uil-calendar-alt"></i> ${post.date}</span>
                        <span class="post-author"><i class="uil uil-user"></i> ${post.author}</span>
                    </div>
                    <h1 class="post-title">${post.title}</h1>
                </div>
                <div class="post-image">
                    <img src="${post.image}" alt="${post.title}">
                </div>
                <div class="post-content">
                    ${post.content}
                </div>
                <div class="post-tags">
                    ${post.tags.map(tag => `<a href="#" class="tag">${tag}</a>`).join('')}
                </div>
            `;

            // Update recent posts
            const recentPostsList = Object.entries(blogPosts)
                .filter(([id]) => id !== postId.toString())
                .slice(0, 3)
                .map(([id, post]) => `
                    <li>
                        <a href="blog-post.php?id=${id}">
                            <div class="post-thumbnail">
                                <img src="${post.image}" alt="${post.title}">
                            </div>
                            <div class="post-info">
                                <h4>${post.title}</h4>
                                <span class="post-date">${post.date}</span>
                            </div>
                        </a>
                    </li>
                `).join('');

            recentPosts.innerHTML = recentPostsList;
        }

        // Load blog post when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const postId = parseInt(urlParams.get('id'));
            if (postId) {
                loadBlogPost(postId);
            }
        });
    </script>
</body>
</html> 