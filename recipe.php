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
    <title>Recipe Details - Recipe Manager</title>
    <!-- for icons  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- bootstrap  -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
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
                                <li><a href="#gallery">Gallery</a></li>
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
                                    <span class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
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

    <section class="recipe-section section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="recipe-content" id="recipeContent">
                        <!-- Recipe content will be loaded dynamically -->
                    </div>
                    <button class="add-to-cart-btn" data-recipe-id="1" data-quantity="1">
                        Add to Cart
                    </button>
                </div>
                <div class="col-lg-4">
                    <div class="recipe-sidebar sticky-sidebar">
                        <div class="recipe-info-box">
                            <h3 class="sidebar-title">Recipe Information</h3>
                            <div id="recipeInfo">
                                <!-- Recipe info will be loaded dynamically -->
                            </div>
                        </div>
                        <div class="adjust-servings-box">
                            <h3 class="sidebar-title">Adjust Servings</h3>
                            <div class="servings-calculator">
                                <div class="form-group">
                                    <label for="currentServings">Current Servings:</label>
                                    <input type="number" id="currentServings" class="form-control" value="4" min="1">
                                </div>
                                <div class="form-group">
                                    <label for="desiredServings">Desired Servings:</label>
                                    <input type="number" id="desiredServings" class="form-control" value="6" min="1">
                                </div>
                                <button class="btn-primary w-100" onclick="adjustServings()">
                                    <i class="uil uil-calculator"></i> Calculate
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts section -->
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/cart.js"></script>
    
    <script>
        // Recipe data
        const recipes = {
            1: {
                name: "Fresh Chicken Veggies",
                category: "Breakfast",
                prepTime: "15 mins",
                cookTime: "20 mins",
                totalTime: "35 mins",
                servings: 4,
                calories: 120,
                image: "assets/images/dish/1.png",
                description: "A delicious and healthy breakfast dish made with fresh chicken and seasonal vegetables.",
                ingredients: [
                    "2 chicken breasts, diced",
                    "2 cups mixed vegetables (carrots, broccoli, bell peppers)",
                    "2 tablespoons olive oil",
                    "2 cloves garlic, minced",
                    "1 teaspoon mixed herbs",
                    "Salt and pepper to taste"
                ],
                instructions: [
                    "Heat olive oil in a large pan over medium heat.",
                    "Add minced garlic and sauté until fragrant.",
                    "Add diced chicken and cook until golden brown.",
                    "Add mixed vegetables and cook until tender-crisp.",
                    "Season with mixed herbs, salt, and pepper.",
                    "Serve hot with your choice of sides."
                ],
                tips: [
                    "Use fresh vegetables for the best flavor and nutrition",
                    "Don't overcook the vegetables to maintain their crunch",
                    "You can prep the ingredients ahead for quick cooking"
                ]
            },
            2: {
                name: "Grilled Fish with Herbs",
                category: "Lunch",
                prepTime: "20 mins",
                cookTime: "15 mins",
                totalTime: "35 mins",
                servings: 2,
                calories: 180,
                image: "assets/images/dish/2.png",
                description: "Perfectly grilled fish seasoned with fresh herbs and lemon, served with a side of roasted vegetables.",
                ingredients: [
                    "2 fish fillets (salmon or sea bass)",
                    "2 tablespoons olive oil",
                    "2 tablespoons fresh herbs (parsley, dill, thyme)",
                    "1 lemon",
                    "2 cloves garlic, minced",
                    "Salt and pepper to taste",
                    "Mixed vegetables for roasting"
                ],
                instructions: [
                    "Preheat the grill to medium-high heat.",
                    "Pat the fish fillets dry and brush with olive oil.",
                    "Mix minced garlic with chopped herbs.",
                    "Season fish with salt, pepper, and herb mixture.",
                    "Grill fish for 4-5 minutes per side until cooked through.",
                    "Squeeze fresh lemon juice over the fish before serving.",
                    "Serve with roasted vegetables."
                ],
                tips: [
                    "Choose fresh fish for the best flavor",
                    "Don't move the fish too much while grilling",
                    "Use a fish spatula for easy flipping"
                ]
            },
            3: {
                name: "Mushroom Risotto",
                category: "Dinner",
                prepTime: "10 mins",
                cookTime: "25 mins",
                totalTime: "35 mins",
                servings: 4,
                calories: 220,
                image: "assets/images/dish/3.png",
                description: "Creamy Italian risotto made with arborio rice and mixed mushrooms, finished with parmesan cheese.",
                ingredients: [
                    "1½ cups arborio rice",
                    "4 cups vegetable broth",
                    "2 cups mixed mushrooms, sliced",
                    "1 onion, finely chopped",
                    "2 cloves garlic, minced",
                    "½ cup white wine (optional)",
                    "½ cup grated parmesan cheese",
                    "2 tablespoons butter",
                    "2 tablespoons olive oil",
                    "Salt and pepper to taste",
                    "Fresh parsley for garnish"
                ],
                instructions: [
                    "Heat broth in a separate pot and keep warm.",
                    "Sauté mushrooms in olive oil until golden, set aside.",
                    "In the same pan, cook onion and garlic until soft.",
                    "Add rice and toast for 2 minutes.",
                    "Add wine if using and stir until absorbed.",
                    "Add warm broth one ladle at a time, stirring constantly.",
                    "Continue adding broth until rice is creamy and al dente.",
                    "Stir in mushrooms, butter, and parmesan cheese.",
                    "Season with salt and pepper.",
                    "Garnish with parsley and serve hot."
                ],
                tips: [
                    "Keep the broth warm while cooking",
                    "Stir constantly for creamy texture",
                    "Don't rush the cooking process"
                ]
            },
            4: {
                name: "Classic Pancakes",
                category: "Breakfast",
                prepTime: "15 mins",
                cookTime: "15 mins",
                totalTime: "30 mins",
                servings: 4,
                calories: 350,
                image: "assets/images/dish/4.png",
                description: "Light and fluffy pancakes served with maple syrup and fresh berries. Perfect for a weekend breakfast!",
                ingredients: [
                    "2 cups all-purpose flour",
                    "2 tablespoons sugar",
                    "2 teaspoons baking powder",
                    "1/2 teaspoon salt",
                    "2 cups milk",
                    "2 large eggs",
                    "2 tablespoons melted butter",
                    "Maple syrup for serving",
                    "Fresh berries for garnish"
                ],
                instructions: [
                    "In a large bowl, whisk together flour, sugar, baking powder, and salt.",
                    "In another bowl, whisk milk, eggs, and melted butter until combined.",
                    "Pour wet ingredients into dry ingredients and whisk until just combined. Don't overmix.",
                    "Heat a non-stick pan or griddle over medium heat.",
                    "Pour 1/4 cup batter for each pancake.",
                    "Cook until bubbles form on surface, then flip and cook other side until golden.",
                    "Serve warm with maple syrup and fresh berries."
                ],
                tips: [
                    "Let the batter rest for 5 minutes before cooking",
                    "Don't overmix the batter",
                    "Keep the pan at a consistent temperature"
                ]
            }
        };

        // Function to load recipe content
        function loadRecipeContent(recipeId) {
            const recipe = recipes[recipeId];
            if (!recipe) return;

            const recipeContent = document.getElementById('recipeContent');
            const recipeInfo = document.getElementById('recipeInfo');

            // Update recipe content
            recipeContent.innerHTML = `
                <div class="recipe-header">
                    <h1 class="recipe-title">${recipe.name}</h1>
                    <div class="recipe-meta">
                        <span class="recipe-category">${recipe.category}</span>
                        <span class="recipe-calories">${recipe.calories} calories</span>
                    </div>
                </div>
                <div class="recipe-image">
                    <img src="${recipe.image}" alt="${recipe.name}">
                </div>
                <div class="recipe-description">
                    <p>${recipe.description}</p>
                </div>
                <div class="recipe-ingredients">
                    <h3>Ingredients</h3>
                    <ul>
                        ${recipe.ingredients.map(ingredient => `<li>${ingredient}</li>`).join('')}
                    </ul>
                </div>
                <div class="recipe-instructions">
                    <h3>Instructions</h3>
                    <ol>
                        ${recipe.instructions.map(instruction => `<li>${instruction}</li>`).join('')}
                    </ol>
                </div>
                <div class="recipe-tips">
                    <h3>Tips</h3>
                    <ul>
                        ${recipe.tips.map(tip => `<li>${tip}</li>`).join('')}
                    </ul>
                </div>
            `;

            // Update recipe info
            recipeInfo.innerHTML = `
                <div class="info-item">
                    <i class="uil uil-clock"></i>
                    <div class="info-content">
                        <span class="info-label">Prep Time</span>
                        <span class="info-value">${recipe.prepTime}</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="uil uil-fire"></i>
                    <div class="info-content">
                        <span class="info-label">Cook Time</span>
                        <span class="info-value">${recipe.cookTime}</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="uil uil-hourglass"></i>
                    <div class="info-content">
                        <span class="info-label">Total Time</span>
                        <span class="info-value">${recipe.totalTime}</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="uil uil-users-alt"></i>
                    <div class="info-content">
                        <span class="info-label">Servings</span>
                        <span class="info-value">${recipe.servings}</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="uil uil-fire"></i>
                    <div class="info-content">
                        <span class="info-label">Calories</span>
                        <span class="info-value">${recipe.calories}</span>
                    </div>
                </div>
            `;
        }

        // Function to adjust servings
        function adjustServings() {
            const currentServings = parseInt(document.getElementById('currentServings').value);
            const desiredServings = parseInt(document.getElementById('desiredServings').value);
            const ratio = desiredServings / currentServings;

            // Update ingredients list
            const ingredientsList = document.querySelector('.recipe-ingredients ul');
            if (ingredientsList) {
                const ingredients = ingredientsList.querySelectorAll('li');
                ingredients.forEach(ingredient => {
                    const text = ingredient.textContent;
                    const match = text.match(/^(\d+(\.\d+)?)\s/);
                    if (match) {
                        const amount = parseFloat(match[1]);
                        const newAmount = (amount * ratio).toFixed(1);
                        ingredient.textContent = text.replace(/^(\d+(\.\d+)?)\s/, `${newAmount} `);
                    }
                });
            }
        }

        // Load recipe content when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const recipeId = parseInt(urlParams.get('id'));
            if (recipeId) {
                loadRecipeContent(recipeId);
            }
        });
    </script>
</body>
</html> 