<?php
require_once dirname(__FILE__) . '/../includes/navbar.php';
?>
<?php
/**
 * Profile Page - User Profile
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ROOT_PATH = dirname(dirname(__FILE__));
require_once $ROOT_PATH . '/config/constants.php';
require_once $ROOT_PATH . '/config/functions.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?page=login');
    exit();
}

$page_title = 'My Profile';

// Get user info
$user = getOneResult("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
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
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: white !important;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            margin: 0 10px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .profile-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .profile-icon {
            font-size: 64px;
            margin-bottom: 20px;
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

    <div class="container py-5">
        <div class="profile-header">
            <div class="profile-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h1><?php echo htmlspecialchars($user['full_name']); ?></h1>
            <p class="mb-0">@<?php echo htmlspecialchars($user['username']); ?></p>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-user-info"></i> Profile Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="text-muted"><strong>Username:</strong></label>
                            </div>
                            <div class="col-md-8">
                                <p><?php echo htmlspecialchars($user['username']); ?></p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="text-muted"><strong>Full Name:</strong></label>
                            </div>
                            <div class="col-md-8">
                                <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="text-muted"><strong>Email:</strong></label>
                            </div>
                            <div class="col-md-8">
                                <p><?php echo htmlspecialchars($user['email']); ?></p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="text-muted"><strong>Role:</strong></label>
                            </div>
                            <div class="col-md-8">
                                <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'manager' ? 'warning' : 'success'); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="text-muted"><strong>Member Since:</strong></label>
                            </div>
                            <div class="col-md-8">
                                <p><?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <h5 class="mb-0"><i class="fas fa-cog"></i> Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-shopping-bag"></i> Browse Products
                        </a>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=my-orders" class="btn btn-info w-100 mb-2">
                            <i class="fas fa-list"></i> My Orders
                        </a>
                        <a href="<?php echo BASE_URL; ?>/index.php?page=logout" class="btn btn-danger w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
