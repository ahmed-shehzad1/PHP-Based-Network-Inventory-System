
<?php
/**
 * Home Page - Hero Section with Product Showcase
 */

$page_title = 'Home';
include ROOT_PATH . '/includes/header.php';

// Get featured products
$products = getAllResults("SELECT * FROM products LIMIT 6");
?>

<div class="container-fluid px-0">
    <!-- Hero Section -->
    <section class="hero mt-3 mx-3" data-aos="fade-up">
        <div class="hero-content">
            <h1><i class="fas fa-cube"></i> Welcome to TechHub Inventory</h1>
            <p class="lead">Your Complete Solution for Inventory and Order Management</p>
            <p style="font-size: 16px; opacity: 0.9;">
                Manage your products, process orders, and streamline your business all from one platform
            </p>
            <div class="mt-4">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=login" class="btn btn-light btn-lg me-2" style="color: var(--primary); font-weight: 600;">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=register" class="btn btn-outline-light btn-lg" style="font-weight: 600;">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn btn-light btn-lg me-2" style="color: var(--primary); font-weight: 600;">
                        <i class="fas fa-shopping-bag"></i> Shop Now
                    </a>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=place-order" class="btn btn-outline-light btn-lg" style="font-weight: 600;">
                        <i class="fas fa-cart-plus"></i> Create Order
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<div class="container">
    <!-- Features Section -->
    <section class="py-5 mt-5">
        <h2 class="text-center mb-5" data-aos="fade-up">
            <i class="fas fa-star"></i> Why Choose Us?
        </h2>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div style="font-size: 48px; color: var(--primary); margin-bottom: 20px;">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h5 class="card-title">LAN Network</h5>
                        <p class="card-text text-muted">
                            Access your inventory system across your local network. Perfect for team collaboration.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div style="font-size: 48px; color: var(--primary); margin-bottom: 20px;">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h5 class="card-title">Role-Based Access</h5>
                        <p class="card-text text-muted">
                            Admin, Manager, and Customer roles with specific permissions for secure operations.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div style="font-size: 48px; color: var(--primary); margin-bottom: 20px;">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h5 class="card-title">Real-Time Analytics</h5>
                        <p class="card-text text-muted">
                            Monitor inventory levels, track orders, and get insights into your business performance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5">
        <h2 class="text-center mb-5" data-aos="fade-up">
            <i class="fas fa-boxes"></i> Featured Products
        </h2>

        <div class="row g-4">
            <?php if ($products): ?>
                <?php foreach ($products as $index => $product): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="product-card">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>" 
                                 class="product-image">
                            <div class="product-info">
                                <h6 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h6>
                                <p class="text-muted" style="font-size: 13px; line-height: 1.4;">
                                    <?php echo substr(htmlspecialchars($product['description']), 0, 60) . '...'; ?>
                                </p>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <div class="product-stock">
                                    <i class="fas fa-boxes"></i> 
                                    <?php echo $product['quantity']; ?> in stock
                                </div>
                                <div class="d-grid gap-2">
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="<?php echo BASE_URL; ?>/index.php?page=place-order" class="btn btn-primary btn-sm">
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
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo BASE_URL; ?>/index.php?page=inventory" class="btn btn-primary btn-lg">
                <i class="fas fa-eye"></i> View All Products
            </a>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5 bg-light rounded-3 mt-5 mb-5 p-5">
        <h2 class="text-center mb-5" data-aos="fade-up">
            <i class="fas fa-cogs"></i> How It Works
        </h2>

        <div class="row g-4">
            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="100">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h5>1. Create Account</h5>
                <p class="text-muted">Sign up as a customer or team member to get started.</p>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="200">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-search"></i>
                </div>
                <h5>2. Browse Products</h5>
                <p class="text-muted">Explore our catalog of tech products and accessories.</p>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="300">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h5>3. Place Order</h5>
                <p class="text-muted">Add items to your cart and submit your order.</p>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="400">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h5>4. Get Approved</h5>
                <p class="text-muted">Admin reviews and approves your order quickly.</p>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-5 mb-5">
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div style="font-size: 36px; color: var(--primary);">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3><?php echo count(getAllResults("SELECT id FROM products")); ?></h3>
                    <p>Products Available</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div style="font-size: 36px; color: var(--success);">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo count(getAllResults("SELECT id FROM users WHERE role = 'customer'")); ?></h3>
                    <p>Active Customers</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div style="font-size: 36px; color: var(--warning);">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3><?php echo count(getAllResults("SELECT id FROM orders")); ?></h3>
                    <p>Orders Processed</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card">
                    <div style="font-size: 36px; color: var(--success);">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h3><?php echo count(getAllResults("SELECT id FROM orders WHERE status = 'completed'")); ?></h3>
                    <p>Completed Orders</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
