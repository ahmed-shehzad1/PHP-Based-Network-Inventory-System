<?php
// Ensure constants are defined
if (!defined('BASE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    define('BASE_URL', $protocol . '://' . $host . '/iti-project');
}
?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php?page=home" style="font-size: 24px; font-weight: 700; color: white !important;">
            <i class="fas fa-cube"></i> TechHub Inventory
        </a>

        <!-- Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Home Link (Always visible) -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?page=home" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px; transition: all 0.3s;">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>

                <!-- About Link (Always visible) -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?page=about" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px; transition: all 0.3s;">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Shopping Dropdown (Logged In Users) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px;">
                            <i class="fas fa-shopping-bag"></i> Shop
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="shopDropdown">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=inventory">
                                <i class="fas fa-boxes"></i> Browse Products
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=place-order">
                                <i class="fas fa-plus-circle"></i> Place Order
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=my-orders">
                                <i class="fas fa-list"></i> My Orders
                            </a></li>
                        </ul>
                    </li>

                    <!-- Management Dropdown (Admin & Manager Only) -->
                    <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'manager'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="managementDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px;">
                                <i class="fas fa-cog"></i> Management
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="managementDropdown">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=dashboard">
                                    <i class="fas fa-chart-line"></i> Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=add-product">
                                    <i class="fas fa-plus"></i> Add Product
                                </a></li>
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=approve-orders">
                                        <i class="fas fa-check-circle"></i> Approve Orders
                                    </a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <!-- User Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px;">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars(substr($_SESSION['username'], 0, 10)); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=profile">
                                <i class="fas fa-user"></i> My Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/index.php?page=logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>

                <?php else: ?>
                    <!-- Login/Register (Not Logged In) -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?page=login" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px;">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?page=register" style="color: rgba(255, 255, 255, 0.9) !important; margin: 0 10px;">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar-nav .dropdown-menu {
        background: white;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .navbar-nav .dropdown-item {
        color: #333;
        transition: all 0.3s;
    }
    
    .navbar-nav .dropdown-item:hover {
        background: #f0f4ff;
        color: #2563eb;
    }
</style>