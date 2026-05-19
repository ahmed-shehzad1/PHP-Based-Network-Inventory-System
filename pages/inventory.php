<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

$page_title = 'Browse Inventory';

// Get all products with search/filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// Get categories
$categories = getAllResults("SELECT DISTINCT category FROM products ORDER BY category");

// Build query with proper prepared statements
if ($search && $category) {
    $products = getAllResults("SELECT * FROM products WHERE product_name LIKE ? AND category = ? ORDER BY product_name", ["%$search%", $category]);
} elseif ($search) {
    $products = getAllResults("SELECT * FROM products WHERE product_name LIKE ? OR description LIKE ? ORDER BY product_name", ["%$search%", "%$search%"]);
} elseif ($category) {
    $products = getAllResults("SELECT * FROM products WHERE category = ? ORDER BY product_name", [$category]);
} else {
    $products = getAllResults("SELECT * FROM products ORDER BY product_name");
}

require_once $ROOT_PATH . '/includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>TechHub Inventory</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1f2937;
            --light: #f3f4f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .container {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        h1 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        /* Product Card Styles */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: var(--light);
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
            min-height: 40px;
        }

        .product-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .product-stock {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .product-category {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 15px;
        }

        .product-info .btn {
            margin-top: auto;
        }

        /* Search & Filter */
        .search-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            color: white;
        }

        .alert {
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            border-left: 4px solid;
        }

        .alert-info {
            border-left-color: var(--primary);
            background: rgba(37, 99, 235, 0.1);
            color: #1e3a8a;
        }

        .text-danger {
            color: var(--danger) !important;
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="display-5 fw-bold mb-2">
                <i class="fas fa-shopping-bag"></i> Product Inventory
            </h1>
            <p class="text-muted">Browse all available products and place orders</p>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="search-section">
        <form method="GET" class="row g-3">
            <input type="hidden" name="page" value="inventory">
            
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search products by name..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="row g-4">
        <?php if ($products): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h6 class="product-name">
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h6>
                            
                            <p class="text-muted" style="font-size: 13px; line-height: 1.4;">
                                <?php 
                                $desc = htmlspecialchars($product['description']);
                                echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc;
                                ?>
                            </p>
                            
                            <div class="product-price">
                                $<?php echo number_format($product['price'], 2); ?>
                            </div>
                            
                            <div class="product-stock">
                                <i class="fas fa-boxes"></i> 
                                <?php echo $product['quantity']; ?> in stock
                                <?php if ($product['quantity'] < 20): ?>
                                    <span class="text-danger ms-2"><i class="fas fa-warning"></i> Low Stock</span>
                                <?php endif; ?>
                            </div>

                            <div class="product-category">
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category']); ?>
                            </div>

                            <div class="d-grid gap-2">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="<?php echo BASE_URL; ?>/index.php?page=place-order" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-shopping-cart"></i> Order Now
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo BASE_URL; ?>/index.php?page=login" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sign-in-alt"></i> Login to Order
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No products found matching your criteria.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="text-center py-3">
            <p class="text-muted mb-0">&copy; 2026 TechHub Inventory Management System. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>