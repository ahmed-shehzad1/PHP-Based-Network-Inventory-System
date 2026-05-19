<?php
/**
 * Dashboard Page - Admin/Manager Only
 */

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager')) {
    header('Location: ' . BASE_URL . '/index.php?page=home');
    exit();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

$page_title = 'Dashboard';

// Get statistics
$total_products = count(getAllResults("SELECT id FROM products"));
$total_orders = count(getAllResults("SELECT id FROM orders"));
$pending_orders = count(getAllResults("SELECT id FROM orders WHERE status = 'pending'"));
$completed_orders = count(getAllResults("SELECT id FROM orders WHERE status = 'completed'"));
$low_stock_items = count(getAllResults("SELECT id FROM products WHERE quantity < 20"));
$total_customers = count(getAllResults("SELECT id FROM users WHERE role = 'customer'"));

// Recent orders - FIX: Use user_id not customer_id
$recent_orders = getAllResults("
    SELECT o.id, o.user_id, o.total_price, o.status, o.created_at, u.full_name, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Recent products
$recent_products = getAllResults("
    SELECT * FROM products 
    ORDER BY created_at DESC 
    LIMIT 5
");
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

        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: white !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            margin: 0 10px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: white !important;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 4px solid var(--primary);
        }

        .stat-card h3 {
            color: var(--primary);
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }

        .table {
            border-collapse: collapse;
        }

        .table thead th {
            background: var(--light);
            border: none;
            font-weight: 600;
            color: var(--dark);
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid var(--light);
            vertical-align: middle;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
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
<?php
// Include navbar
require_once dirname(__FILE__) . '/../includes/navbar.php';
?>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="display-5 fw-bold mb-2">
                    <i class="fas fa-chart-line"></i> Dashboard
                </h1>
                <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div style="font-size: 32px; color: var(--primary); margin-bottom: 10px;">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h5 class="text-muted mb-2">Total Products</h5>
                    <h3><?php echo $total_products; ?></h3>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card" style="border-top-color: var(--warning);">
                    <div style="font-size: 32px; color: var(--warning); margin-bottom: 10px;">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <h5 class="text-muted mb-2">Pending Orders</h5>
                    <h3><?php echo $pending_orders; ?></h3>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card" style="border-top-color: var(--success);">
                    <div style="font-size: 32px; color: var(--success); margin-bottom: 10px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="text-muted mb-2">Completed Orders</h5>
                    <h3><?php echo $completed_orders; ?></h3>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card" style="border-top-color: var(--danger);">
                    <div style="font-size: 32px; color: var(--danger); margin-bottom: 10px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h5 class="text-muted mb-2">Low Stock Items</h5>
                    <h3><?php echo $low_stock_items; ?></h3>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Recent Orders</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($recent_orders): ?>
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td><strong>#<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                            <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                            <td>
                                                <?php
                                                $status_colors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'info',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger'
                                                ];
                                                $color = $status_colors[$order['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $color; ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted text-center py-4 mb-0">No orders yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-boxes"></i> Recent Products</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($recent_products): ?>
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Added</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_products as $product): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                            <td><strong>$<?php echo number_format($product['price'], 2); ?></strong></td>
                                            <td>
                                                <span class="badge bg-<?php echo $product['quantity'] < 20 ? 'warning' : 'success'; ?>">
                                                    <?php echo $product['quantity']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted text-center py-4 mb-0">No products yet</p>
                        <?php endif; ?>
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