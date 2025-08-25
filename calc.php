<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']) && isset($_SESSION['user_name']);

$result = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $height = $_POST['height'] ?? '';
    $activity = $_POST['activity'] ?? '';
    
    if (empty($age) || empty($gender) || empty($weight) || empty($height) || empty($activity)) {
        $error = "Please fill in all fields";
    } else {
        // Calculate BMR using Mifflin-St Jeor Equation
        if ($gender == 'male') {
            $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
        } else {
            $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
        }
        
        // Activity multiplier
        $activity_multiplier = [
            'sedentary' => 1.2,
            'light' => 1.375,
            'moderate' => 1.55,
            'very_active' => 1.725,
            'extra_active' => 1.9
        ];
        
        $tdee = $bmr * $activity_multiplier[$activity];
        
        $result = "Your daily calorie needs are approximately " . round($tdee) . " calories per day.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Calculator - Recipe Manager</title>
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
                        <a href="index.html">
                            <img src="logo.png" width="160" height="36" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="main-navigation">
                        <button class="menu-toggle"><span></span><span></span></button>
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="index.html">Home</a></li>
                                <li><a href="about.html">About</a></li>
                                <li><a href="menu.html">Menu</a></li>
                                <li><a href="calculator.html" class="active-menu">Calculator</a></li>
                                <li><a href="blog.html">Blog</a></li>
                                <li><a href="#contact">Contact</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="calculator-section section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">Recipe Calculator</p>
                        <h2 class="h2-title">Recipe Cost Calculator</h2>
                        <div class="sec-title-shape mb-4">
                            <img src="assets/images/title-shape.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="calculator-box">
                        <h2 class="h2-title text-center mb-4">Recipe Cost Calculator</h2>
                        
                        <form id="recipeCalculator" class="calculator-form">
                            <!-- Recipe Details -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="recipeName">Recipe Name</label>
                                    <input type="text" id="recipeName" class="form-input" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="servings">Number of Servings</label>
                                    <input type="number" id="servings" class="form-input" required min="1">
                                </div>
                            </div>

                            <!-- Method -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label for="method">Method</label>
                                    <textarea id="method" class="form-input" rows="4"></textarea>
                                </div>
                            </div>

                            <!-- Ingredients Table -->
                            <div class="table-responsive mb-4">
                                <table class="table" id="ingredientsTable">
                                    <thead>
                                        <tr>
                                            <th>Ingredient Name</th>
                                            <th>Qty Purchased</th>
                                            <th>Cost of Goods</th>
                                            <th>Qty used in Recipe</th>
                                            <th>Total Cost</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ingredientsList">
                                        <tr>
                                            <td><input type="text" class="form-input ingredient-name" required></td>
                                            <td><input type="number" class="form-input qty-purchased" step="0.01" required></td>
                                            <td><input type="number" class="form-input cost-of-goods" step="0.01" required></td>
                                            <td><input type="number" class="form-input qty-used" step="0.01" required></td>
                                            <td><span class="total-cost">0.00</span></td>
                                            <td><button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button type="button" id="addIngredient" class="sec-btn">+ Add Extra Ingredient</button>
                            </div>

                            <!-- Calculations -->
                            <div class="calculator-result">
                                <div class="result-row">
                                    <span>Total Batch Cost:</span>
                                    <span id="totalBatchCost">$0.00</span>
                                </div>
                                <div class="result-row">
                                    <span>With GST (10%):</span>
                                    <span id="totalWithGST">$0.00</span>
                                </div>
                                <div class="result-row">
                                    <span>Total Per Serve:</span>
                                    <span id="totalPerServe">$0.00</span>
                                </div>
                                <div class="result-row">
                                    <span>Selling Price per serve:</span>
                                    <input type="number" id="sellingPrice" class="form-input" step="0.01" required>
                                </div>
                                <div class="result-row">
                                    <span>Food Gross Profit %:</span>
                                    <span id="grossProfitPercent">0%</span>
                                </div>
                                <div class="result-row">
                                    <span>Food Mark up %:</span>
                                    <span id="markupPercent">0%</span>
                                </div>
                                <div class="result-row">
                                    <span>Total Generated Profit:</span>
                                    <span id="totalProfit">$0.00</span>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" id="calculate" class="sec-btn primary-btn">Calculate</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts section -->
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calculator = {
                init: function() {
                    this.bindEvents();
                    this.updateCalculations();
                },

                bindEvents: function() {
                    document.getElementById('addIngredient').addEventListener('click', this.addIngredient.bind(this));
                    document.getElementById('recipeCalculator').addEventListener('input', this.updateCalculations.bind(this));
                    document.getElementById('recipeCalculator').addEventListener('submit', this.handleSubmit.bind(this));
                },

                addIngredient: function() {
                    const tbody = document.getElementById('ingredientsList');
                    const newRow = document.createElement('tr');
                    newRow.innerHTML = `
                        <td><input type="text" class="form-input ingredient-name" required></td>
                        <td><input type="number" class="form-input qty-purchased" step="0.01" required></td>
                        <td><input type="number" class="form-input cost-of-goods" step="0.01" required></td>
                        <td><input type="number" class="form-input qty-used" step="0.01" required></td>
                        <td><span class="total-cost">0.00</span></td>
                        <td><button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button></td>
                    `;
                    tbody.appendChild(newRow);
                },

                updateCalculations: function() {
                    const rows = document.querySelectorAll('#ingredientsList tr');
                    let totalBatchCost = 0;

                    rows.forEach(row => {
                        const qtyPurchased = parseFloat(row.querySelector('.qty-purchased').value) || 0;
                        const costOfGoods = parseFloat(row.querySelector('.cost-of-goods').value) || 0;
                        const qtyUsed = parseFloat(row.querySelector('.qty-used').value) || 0;
                        
                        const costPerUnit = costOfGoods / qtyPurchased;
                        const totalCost = costPerUnit * qtyUsed;
                        
                        row.querySelector('.total-cost').textContent = totalCost.toFixed(2);
                        totalBatchCost += totalCost;
                    });

                    const servings = parseFloat(document.getElementById('servings').value) || 1;
                    const sellingPrice = parseFloat(document.getElementById('sellingPrice').value) || 0;
                    
                    const withGST = totalBatchCost * 1.1;
                    const perServe = withGST / servings;
                    const profitPerServe = sellingPrice - perServe;
                    const totalProfit = profitPerServe * servings;
                    const grossProfitPercent = ((sellingPrice - perServe) / sellingPrice) * 100;
                    const markupPercent = ((sellingPrice - perServe) / perServe) * 100;

                    document.getElementById('totalBatchCost').textContent = `$${totalBatchCost.toFixed(2)}`;
                    document.getElementById('totalWithGST').textContent = `$${withGST.toFixed(2)}`;
                    document.getElementById('totalPerServe').textContent = `$${perServe.toFixed(2)}`;
                    document.getElementById('grossProfitPercent').textContent = `${grossProfitPercent.toFixed(1)}%`;
                    document.getElementById('markupPercent').textContent = `${markupPercent.toFixed(1)}%`;
                    document.getElementById('totalProfit').textContent = `$${totalProfit.toFixed(2)}`;
                },

                handleSubmit: function(e) {
                    e.preventDefault();
                    this.updateCalculations();
                }
            };

            calculator.init();
        });

        function removeIngredient(button) {
            const row = button.closest('tr');
            if (document.querySelectorAll('#ingredientsList tr').length > 1) {
                row.remove();
                calculator.updateCalculations();
            }
        }
    </script>
</body>

</html> 