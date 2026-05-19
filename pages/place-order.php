<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?page=login');
    exit();
}

$error = '';
$success = '';

// Get all products
$products = getAllResults("SELECT * FROM products WHERE quantity > 0");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_items = [];
    $total_price = 0;

    // Collect order items from POST
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'quantity_') === 0) {
            $product_id = str_replace('quantity_', '', $key);
            $quantity = (int)$value;

            if ($quantity > 0) {
                $product = getOneResult("SELECT * FROM products WHERE id = ?", [$product_id]);
                
                if (!$product) {
                    $error = 'Product not found';
                    break;
                }

                if ($product['quantity'] < $quantity) {
                    $error = 'Insufficient stock for ' . htmlspecialchars($product['product_name']);
                    break;
                }

                $order_items[] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'price' => $product['price'],
                    'subtotal' => $product['price'] * $quantity
                ];

                $total_price += $product['price'] * $quantity;
            }
        }
    }

    if (empty($order_items)) {
        $error = 'Please select at least one product';
    } elseif (!$error) {
        // Insert order - USE user_id NOT customer_id
        $insert_order = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)";
        if (runQuery($insert_order, [$_SESSION['user_id'], $total_price, 'pending'])) {
            // Get the last inserted order ID
            $last_order = getOneResult("SELECT id FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1", [$_SESSION['user_id']]);
            $order_id = $last_order['id'];

            // Insert order items
            $all_success = true;
            foreach ($order_items as $item) {
                $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                if (!runQuery($insert_item, [$order_id, $item['product_id'], $item['quantity'], $item['price']])) {
                    $all_success = false;
                    break;
                }

                // Update product quantity
                $update_qty = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
                runQuery($update_qty, [$item['quantity'], $item['product_id']]);
            }

            if ($all_success) {
                $success = '✅ Order placed successfully! Order ID: #' . str_pad($order_id, 4, '0', STR_PAD_LEFT);
            } else {
                $error = 'Error adding items to order';
            }
        } else {
            $error = 'Failed to create order. Please try again.';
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
    <title>Place Order - TechHub Inventory</title>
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
            overflow: hidden;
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

        .product-item {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .product-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #f0f0f0;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .product-stock {
            color: #666;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .quantity-input {
            width: 80px;
            padding: 8px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            text-align: center;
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

        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .summary-total {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            padding-top: 10px;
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
    <div class="row">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <h2><i class="fas fa-shopping-cart"></i> Place Your Order</h2>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="row g-4">
                            <?php if ($products): ?>
                                <?php foreach ($products as $product): ?>
                                    <div class="col-md-6">
                                        <div class="product-item">
                                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                                                 class="product-image">
                                            
                                            <div class="product-name">
                                                <?php echo htmlspecialchars($product['product_name']); ?>
                                            </div>
                                            
                                            <div class="product-price">
                                                $<?php echo number_format($product['price'], 2); ?>
                                            </div>
                                            
                                            <div class="product-stock">
                                                <i class="fas fa-boxes"></i> 
                                                <?php echo $product['quantity']; ?> available
                                            </div>

                                            <div>
                                                <label for="quantity_<?php echo $product['id']; ?>" class="form-label">
                                                    Quantity:
                                                </label>
                                                <input 
                                                    type="number" 
                                                    class="quantity-input" 
                                                    id="quantity_<?php echo $product['id']; ?>" 
                                                    name="quantity_<?php echo $product['id']; ?>" 
                                                    value="0"
                                                    min="0"
                                                    max="<?php echo $product['quantity']; ?>"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No products available for ordering right now.
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($products): ?>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-submit btn-lg">
                                    <i class="fas fa-check"></i> Place Order
                                </button>
                                <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn btn-outline-secondary btn-lg ms-2">
                                    <i class="fas fa-arrow-left"></i> Continue Shopping
                                </a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Your Name:</strong> <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <p><strong>Role:</strong> <span class="badge bg-primary"><?php echo ucfirst($_SESSION['role']); ?></span></p>
                    <hr>
                    <p class="text-muted"><i class="fas fa-lightbulb"></i> Select quantities for products you want to order and click "Place Order".</p>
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