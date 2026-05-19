<?php
/**
 * Approve Orders Page - Admin/Manager Only
 */

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager')) {
    header('Location: ' . BASE_URL . '/index.php?page=home');
    exit();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

$page_title = 'Approve Orders';

// Get all orders - FIXED: Use user_id not customer_id
$all_orders = getAllResults("
    SELECT o.id, o.user_id, o.total_price, o.status, o.created_at, u.full_name, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = trim($_POST['status']);
    
    $allowed_statuses = ['pending', 'approved', 'completed', 'cancelled'];
    
    if (in_array($new_status, $allowed_statuses)) {
        $updated = runQuery("UPDATE orders SET status = ? WHERE id = ?", [$new_status, $order_id]);
        if ($updated) {
            header('Location: ' . BASE_URL . '/index.php?page=approve-orders');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>TechHub Inventory</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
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
require_once dirname(__FILE__) . '/../includes/navbar.php';
?>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="display-5 fw-bold mb-2">
                    <i class="fas fa-check-circle"></i> Approve Orders
                </h1>
                <p class="text-muted">Review and approve pending customer orders</p>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-list"></i> All Orders</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($all_orders): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Total Price</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($all_orders as $order): ?>
                                            <tr>
                                                <td><strong>#<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($order['full_name']); ?></strong><br>
                                                    <small class="text-muted">@<?php echo htmlspecialchars($order['username']); ?></small>
                                                </td>
                                                <td><strong>$<?php echo number_format($order['total_price'], 2); ?></strong></td>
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
                                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                                <td>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                        <?php if ($order['status'] == 'pending'): ?>
                                                            <button type="submit" name="status" value="approved" class="btn btn-success btn-sm">
                                                                <i class="fas fa-check"></i> Approve
                                                            </button>
                                                        <?php elseif ($order['status'] == 'approved'): ?>
                                                            <button type="submit" name="status" value="completed" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-shipping-fast"></i> Complete
                                                            </button>
                                                        <?php endif; ?>
                                                        <button type="submit" name="status" value="cancelled" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-times"></i> Cancel
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-4 mb-0">No orders found</p>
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
