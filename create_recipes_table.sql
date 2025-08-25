-- Drop existing table if it exists
DROP TABLE IF EXISTS recipes;

-- Create recipes table with correct structure
CREATE TABLE recipes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    calories VARCHAR(50),
    type VARCHAR(50),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample recipes
INSERT INTO recipes (name, description, price, image, calories, type, category) VALUES
('Fresh Chicken Veggies', 'Delicious fresh chicken with vegetables', 499.00, 'assets/images/dish/1.png', '120 calories', 'Non Veg', 'breakfast'),
('Grilled Fish with Herbs', 'Perfectly grilled fish with fresh herbs', 699.00, 'assets/images/dish/2.png', '180 calories', 'Non Veg', 'lunch'),
('Mushroom Risotto', 'Creamy Italian risotto with mushrooms', 599.00, 'assets/images/dish/3.png', '220 calories', 'Veg', 'dinner'),
('Classic Pancakes', 'Fluffy pancakes with maple syrup', 299.00, 'assets/images/dish/4.png', '350 calories', 'Veg', 'breakfast'),
('Quinoa Buddha Bowl', 'Healthy bowl with quinoa and vegetables', 449.00, 'assets/images/dish/5.png', '280 calories', 'Veg', 'lunch'),
('Grilled Chicken Steak', 'Juicy grilled chicken steak', 649.00, 'assets/images/dish/6.png', '420 calories', 'Non Veg', 'dinner'),
('Avocado Toast', 'Fresh avocado on toasted bread', 349.00, 'assets/images/dish/7.jpg', '280 calories', 'Veg', 'breakfast'),
('Mediterranean Salad', 'Fresh Mediterranean style salad', 399.00, 'assets/images/dish/8.jpg', '220 calories', 'Veg', 'lunch'),
('Seafood Pasta', 'Pasta with mixed seafood', 599.00, 'assets/images/dish/9.jpg', '380 calories', 'Non Veg', 'dinner'),
('French Toast', 'Classic French toast with berries', 329.00, 'assets/images/dish/10.jpg', '320 calories', 'Veg', 'breakfast'),
('Teriyaki Chicken Bowl', 'Japanese style chicken bowl', 549.00, 'assets/images/dish/11.webp', '450 calories', 'Non Veg', 'lunch'),
('Beef Steak', 'Premium cut beef steak', 799.00, 'assets/images/dish/12.jpg', '520 calories', 'Non Veg', 'dinner'); 