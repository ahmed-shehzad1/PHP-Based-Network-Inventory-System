<?php
header('Content-Type: text/html; charset=utf-8');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iti_inventory";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "✅ Connected to MySQL successfully<br>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database created or already exists<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->select_db($dbname);

// Create users table
$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role VARCHAR(50) DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($users_sql) === TRUE) {
    echo "✅ Users table ready<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

// Create products table
$products_sql = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(50),
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($products_sql) === TRUE) {
    echo "✅ Products table ready<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

// Create orders table (FIXED: user_id instead of customer_id)
$orders_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($orders_sql) === TRUE) {
    echo "✅ Orders table ready<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

// Create order items table
$order_items_sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";

if ($conn->query($order_items_sql) === TRUE) {
    echo "✅ Order items table ready<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

// Insert demo users with HASHED passwords
$check_users = $conn->query("SELECT COUNT(*) as count FROM users");
$user_count = $check_users->fetch_assoc()['count'];

if ($user_count == 0) {
    $admin_pass = password_hash("admin123", PASSWORD_BCRYPT);
    $manager_pass = password_hash("manager123", PASSWORD_BCRYPT);
    $customer_pass = password_hash("customer123", PASSWORD_BCRYPT);

    $insert_users = "INSERT INTO users (username, email, password, full_name, role) VALUES
    ('admin', 'admin@iti.com', '$admin_pass', 'Administrator', 'admin'),
    ('manager', 'manager@iti.com', '$manager_pass', 'Manager User', 'manager'),
    ('john_customer', 'john@iti.com', '$customer_pass', 'John Doe', 'customer')";

    if ($conn->query($insert_users) === TRUE) {
        echo "✅ Demo users created<br>";
    } else {
        echo "❌ Error inserting users: " . $conn->error;
    }
}

// Insert demo products
$check_products = $conn->query("SELECT COUNT(*) as count FROM products");
$product_count = $check_products->fetch_assoc()['count'];

if ($product_count == 0) {
    $insert_products = "INSERT INTO products (product_name, description, price, quantity, category, image_url) VALUES
    ('Dell Laptop', 'High-performance laptop for work and gaming', 899.99, 15, 'Electronics', 'https://via.placeholder.com/300x300?text=Dell+Laptop'),
    ('Magic Mouse', 'Wireless mouse with smooth scrolling', 79.99, 45, 'Accessories', 'https://via.placeholder.com/300x300?text=Magic+Mouse'),
    ('USB Hub', '7-port USB 3.0 hub with fast charging', 49.99, 60, 'Accessories', 'https://via.placeholder.com/300x300?text=USB+Hub'),
    ('Gaming Keyboard', 'Mechanical keyboard with RGB lighting', 129.99, 30, 'Accessories', 'https://via.placeholder.com/300x300?text=Gaming+Keyboard'),
    ('4K Monitor', '27-inch 4K display with HDR support', 399.99, 8, 'Electronics', 'https://via.placeholder.com/300x300?text=4K+Monitor'),
    ('Wireless Headphones', 'Noise-cancelling Bluetooth headphones', 199.99, 25, 'Audio', 'https://via.placeholder.com/300x300?text=Headphones'),
    ('SSD 1TB', 'Fast NVMe SSD for storage', 149.99, 50, 'Storage', 'https://via.placeholder.com/300x300?text=SSD+1TB'),
    ('Phone Stand', 'Adjustable aluminum phone stand', 29.99, 100, 'Accessories', 'https://via.placeholder.com/300x300?text=Phone+Stand'),
    ('Webcam 4K', 'Professional 4K webcam with microphone', 89.99, 35, 'Electronics', 'https://via.placeholder.com/300x300?text=Webcam+4K'),
    ('Cooling Pad', 'Laptop cooling pad with 5 fans', 59.99, 40, 'Accessories', 'https://via.placeholder.com/300x300?text=Cooling+Pad')";

    if ($conn->query($insert_products) === TRUE) {
        echo "✅ 10 products added<br>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
echo "<br><h2>✅ DATABASE SETUP COMPLETE!</h2>";
echo "<p><a href='../auth/login.php' style='font-size: 18px;'>Go to Login →</a></p>";
?>