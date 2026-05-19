<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "iti_inventory");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user info
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Get dashboard stats
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='pending'")->fetch_assoc()['count'];
$completed_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='completed'")->fetch_assoc()['count'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .sidebar {
            background: white;
            height: 100vh;
            box-shadow: 2px 0 8px rgba(0,0,0,0.08);
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
            padding-top: 20px;
        }

        .sidebar a {
            color: #555;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            border-left: 3px solid transparent;
            transition: all 0.3s;
            margin: 5px 0;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #f0f1ff;
            border-left-color: var(--primary);
            color: var(--primary);
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border-top: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .stat-card h5 {
            color: #999;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-card h2 {
            color: var(--primary);
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-card small {
            color: var(--success);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-boxes"></i> Inventory Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($username); ?> (<?php echo ucfirst($role); ?>)
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../auth/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
<a href="index.php?page=dashboard" class="active">
    <i class="fas fa-chart-line"></i> Dashboard
</a>

<a href="index.php?page=inventory">
    <i class="fas fa-boxes"></i> Inventory
</a>

<a href="index.php?page=place-order">
    <i class="fas fa-receipt"></i> Orders
</a>

<a href="index.php?page=about">
    <i class="fas fa-home"></i> About
</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2><i class="fas fa-chart-line"></i> Dashboard</h2>
                <p class="text-muted">Welcome back, <?php echo htmlspecialchars($username); ?>!</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h5>Total Products</h5>
                    <h2><?php echo $total_products; ?></h2>
                    <small><i class="fas fa-arrow-up"></i> In inventory</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-top-color: var(--warning);">
                    <h5>Pending Orders</h5>
                    <h2 style="color: var(--warning);"><?php echo $pending_orders; ?></h2>
                    <small style="color: var(--warning);"><i class="fas fa-clock"></i> Awaiting approval</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-top-color: var(--success);">
                    <h5>Completed Orders</h5>
                    <h2 style="color: var(--success);"><?php echo $completed_orders; ?></h2>
                    <small style="color: var(--success);"><i class="fas fa-check"></i> Successfully delivered</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-top-color: var(--danger);">
                    <h5>Total Orders</h5>
                    <h2 style="color: var(--danger);"><?php echo $total_orders; ?></h2>
                    <small style="color: var(--danger);"><i class="fas fa-receipt"></i> All time</small>
                </div>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Welcome to Inventory Manager!</h5>
                <p class="card-text">You are logged in as <strong><?php echo htmlspecialchars($username); ?></strong> with <strong><?php echo ucfirst($role); ?></strong> role.</p>
                <p class="card-text">Use the sidebar to navigate through different sections of the application.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
