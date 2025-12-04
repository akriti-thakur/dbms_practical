-- Create the restaurant database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create menu_items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(8, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample menu items
INSERT INTO menu_items (name, description, price) VALUES
('Grilled Chicken Burger', 'Juicy grilled chicken breast with lettuce, tomato, and special sauce', 9.99),
('Caesar Salad', 'Fresh romaine lettuce with parmesan cheese, croutons, and caesar dressing', 7.99),
('Margherita Pizza', 'Classic pizza with fresh mozzarella, basil, and tomato sauce', 12.99),
('Spaghetti Carbonara', 'Creamy pasta with bacon, eggs, and parmesan cheese', 11.99),
('Grilled Salmon', 'Fresh salmon fillet with garlic butter and seasonal vegetables', 14.99),
('Chocolate Lava Cake', 'Warm chocolate cake with molten center and vanilla ice cream', 6.99),
('Margherita Pizza Slice', 'Single slice of our famous margherita pizza', 3.99),
('House Special Burger', 'Double beef patties with cheese, bacon, and all the toppings', 13.99),
('Vegetable Stir Fry', 'Mixed fresh vegetables in a light soy-ginger sauce', 8.99),
('Tiramisu', 'Traditional Italian dessert with mascarpone and espresso', 5.99);
