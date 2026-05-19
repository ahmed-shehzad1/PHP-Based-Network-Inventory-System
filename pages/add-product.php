<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

// Check if user is admin or manager
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager')) {
    header('Location: ' . BASE_URL . '/index.php?page=home');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = trim($_POST['product_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $image_url = trim($_POST['image_url'] ?? 'https://via.placeholder.com/300x300?text=No+Image');

    if (empty($product_name) || empty($price) || empty($quantity)) {
        $error = 'Please fill in all required fields';
    } elseif ($price <= 0 || $quantity < 0) {
        $error = 'Price and quantity must be valid numbers';
    } else {
        // Insert product - NO created_by column!
        $insert = "INSERT INTO products (product_name, description, price, quantity, category, image_url) 
                   VALUES (?, ?, ?, ?, ?, ?)";
        
        if (runQuery($insert, [$product_name, $description, $price, $quantity, $category, $image_url])) {
            $success = 'Product added successfully!';
        } else {
            $error = 'Failed to add product. Please try again.';
        }
    }
}

require_once $ROOT_PATH . '/includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - TechHub Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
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

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 20px;
        }

        .card-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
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

        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            color: white;
        }

        .btn-back {
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            color: var(--primary);
        }

        .alert {
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            border-left: 4px solid;
        }

        .alert-success {
            border-left-color: #10b981;
            background: rgba(16, 185, 129, 0.1);
            color: #065f46;
        }

        .alert-danger {
            border-left-color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
            color: #7f1d1d;
        }

        footer {
            background: #1f2937;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="mb-4">
                <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Inventory
                </a>
            </div>

            <!-- Card -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
                </div>

                <div class="card-body p-5">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <!-- Product Name -->
                        <div class="mb-3">
                            <label for="product_name" class="form-label">
                                <i class="fas fa-box"></i> Product Name *
                            </label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="product_name" 
                                name="product_name" 
                                placeholder="Enter product name"
                                required
                            >
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i> Description
                            </label>
                            <textarea 
                                class="form-control" 
                                id="description" 
                                name="description" 
                                placeholder="Enter product description"
                                rows="3"
                            ></textarea>
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label for="price" class="form-label">
                                <i class="fas fa-dollar-sign"></i> Price ($) *
                            </label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="price" 
                                name="price" 
                                placeholder="0.00"
                                step="0.01"
                                min="0"
                                required
                            >
                        </div>

                        <!-- Quantity -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label">
                                <i class="fas fa-cubes"></i> Quantity *
                            </label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="quantity" 
                                name="quantity" 
                                placeholder="0"
                                min="0"
                                required
                            >
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label">
                                <i class="fas fa-tag"></i> Category
                            </label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Select a category</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Accessories">Accessories</option>
                                <option value="Audio">Audio</option>
                                <option value="Storage">Storage</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Image URL -->
                        <div class="mb-4">
                            <label for="image_url" class="form-label">
                                <i class="fas fa-image"></i> Image URL
                            </label>
                            <input 
                                type="url" 
                                class="form-control" 
                                id="image_url" 
                                name="image_url" 
                                placeholder="https://via.placeholder.com/300x300"
                            >
                            <small class="text-muted">Leave blank for default placeholder</small>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-sm-flex gap-sm-2">
                            <button type="submit" class="btn btn-submit flex-grow-1">
                                <i class="fas fa-save"></i> Add Product
                            </button>
                            <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn btn-outline-secondary flex-grow-1">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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