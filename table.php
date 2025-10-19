<?php
$host = "localhost";
$user = "root";
$pass = "";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS food_order_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db("food_order_db");

// ========================
// CLEAR EXISTING DATA (for development)
// ========================
// Disable foreign key checks temporarily
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// Clear existing data
$conn->query("DELETE FROM order_items");
$conn->query("DELETE FROM orders");
$conn->query("DELETE FROM foods");
$conn->query("DELETE FROM users");

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

echo "Existing data cleared.<br>";

// ========================
// 1️⃣ USERS TABLE
// ========================
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_users) === TRUE) {
    echo "Table 'users' created successfully.<br>";
} else {
    die("Error creating users table: " . $conn->error);
}

// ========================
// 2️⃣ FOODS TABLE
// ========================
$sql_foods = "CREATE TABLE IF NOT EXISTS foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL
)";
if ($conn->query($sql_foods) === TRUE) {
    echo "Table 'foods' created successfully.<br>";
} else {
    die("Error creating foods table: " . $conn->error);
}

// Insert sample food items
$sql_insert_foods = "INSERT INTO foods (name, description, price, image) VALUES
('Margherita Pizza', 'Classic cheese and tomato pizza', 299.00, 'images/pizza.jpg'),
('Veg Burger', 'Loaded with fresh veggies and cheese', 149.00, 'images/burger.jpg'),
('Chicken Roll', 'Juicy chicken wrapped in soft bread', 199.00, 'images/chickenroll.jpg'),
('Pasta Alfredo', 'Creamy Italian white sauce pasta', 249.00, 'images/pasta.jpg'),
('Cold Coffee', 'Refreshing chilled coffee with ice cream', 99.00, 'images/coldcoffee.jpg'),
('Chocolate Cake', 'Rich and moist chocolate delight', 179.00, 'images/chocolatecake.jpg')";
if ($conn->query($sql_insert_foods) === TRUE) {
    echo "Sample food items inserted.<br>";
} else {
    echo "Error inserting foods (may already exist): " . $conn->error . "<br>";
}

// ========================
// 3️⃣ ORDERS TABLE
// ========================
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2),
    payment_status ENUM('Pending', 'Paid', 'Failed', 'Cancelled') DEFAULT 'Pending',
    razorpay_payment_id VARCHAR(100),
    delivery_address TEXT,
    delivery_phone VARCHAR(20),
    delivery_name VARCHAR(100),
    order_status ENUM('Placed', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled') DEFAULT 'Placed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if ($conn->query($sql_orders) === TRUE) {
    echo "Table 'orders' created successfully.<br>";
} else {
    die("Error creating orders table: " . $conn->error);
}

// ========================
// 4️⃣ ORDER_ITEMS TABLE
// ========================
$sql_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    food_id INT,
    quantity INT DEFAULT 1,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (food_id) REFERENCES foods(id)
)";
if ($conn->query($sql_order_items) === TRUE) {
    echo "Table 'order_items' created successfully.<br>";
} else {
    die("Error creating order_items table: " . $conn->error);
}

echo "<br>✅ All tables created and sample data inserted successfully.";

// Close connection
$conn->close();
?>
