<?php
/**
 * About Page
 */

$page_title = 'About Us';
include ROOT_PATH . '/includes/header.php';
?>

<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12" data-aos="fade-up">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-info-circle"></i> About TechHub Inventory
            </h1>
            <p class="lead text-muted">
                Learn more about our innovative inventory management solution
            </p>
        </div>
    </div>

    <!-- Mission Section -->
    <section class="row mb-5" data-aos="fade-up">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-5">
                    <h2 class="mb-3"><i class="fas fa-bullseye text-primary"></i> Our Mission</h2>
                    <p class="text-muted">
                        We are committed to providing a simple, efficient, and reliable inventory management system 
                        that helps businesses of all sizes streamline their operations, reduce manual work, and make 
                        data-driven decisions.
                    </p>
                    <p class="text-muted">
                        Our platform enables teams to collaborate seamlessly across local networks, ensuring real-time 
                        inventory updates and order management.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-5">
                    <h2 class="mb-3"><i class="fas fa-eye text-primary"></i> Our Vision</h2>
                    <p class="text-muted">
                        To become the go-to inventory management solution for small to medium-sized businesses looking 
                        for reliable, affordable, and easy-to-use software that doesn't require complex setups or 
                        extensive training.
                    </p>
                    <p class="text-muted">
                        We believe that good technology should empower teams, not complicate their work.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features -->
    <section class="py-5 mb-5">
        <h2 class="text-center mb-5 fw-bold" data-aos="fade-up">
            <i class="fas fa-star"></i> Key Features
        </h2>

        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-network-wired text-primary"></i> LAN-Based Infrastructure
                        </h5>
                        <p class="text-muted">
                            Access the system from any device on your local network. No internet required, ensuring 
                            privacy and speed.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-users text-primary"></i> Multi-User Support
                        </h5>
                        <p class="text-muted">
                            Multiple team members can work simultaneously with different roles and permissions 
                            for secure operations.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-boxes text-primary"></i> Inventory Management
                        </h5>
                        <p class="text-muted">
                            Track product quantities, manage stock levels, and receive alerts for low inventory items.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-receipt text-primary"></i> Order Management
                        </h5>
                        <p class="text-muted">
                            Create, track, and manage orders with approval workflows and status updates.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-lock text-primary"></i> Role-Based Access Control
                        </h5>
                        <p class="text-muted">
                            Admin, Manager, and Customer roles with granular permissions for secure data access.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="fas fa-chart-bar text-primary"></i> Real-Time Analytics
                        </h5>
                        <p class="text-muted">
                            Get instant insights into inventory levels, orders, and business metrics with a dashboard.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5 bg-light rounded-3 p-5 mb-5" data-aos="fade-up">
        <h2 class="text-center mb-5 fw-bold">
            <i class="fas fa-cogs"></i> How Our System Works
        </h2>

        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-server"></i>
                </div>
                <h5>1. Server Setup</h5>
                <p class="text-muted">
                    One laptop hosts the application and database. All data is stored centrally and securely.
                </p>
            </div>

            <div class="col-md-4 text-center">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-wifi"></i>
                </div>
                <h5>2. Network Connection</h5>
                <p class="text-muted">
                    Other laptops connect via the same local network. No special setup required.
                </p>
            </div>

            <div class="col-md-4 text-center">
                <div style="font-size: 48px; color: var(--primary); margin-bottom: 15px;">
                    <i class="fas fa-globe"></i>
                </div>
                <h5>3. Web Access</h5>
                <p class="text-muted">
                    Access the application through any web browser using the server IP address.
                </p>
            </div>
        </div>
    </section>

    <!-- Technology Stack -->
    <section class="py-5">
        <h2 class="text-center mb-5 fw-bold" data-aos="fade-up">
            <i class="fas fa-code"></i> Technology Stack
        </h2>

        <div class="row g-4">
            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div style="font-size: 36px; color: #777BB4; margin-bottom: 15px;">
                            <i class="fab fa-php"></i>
                        </div>
                        <h5>PHP 7.4+</h5>
                        <p class="text-muted text-sm">Backend server-side logic</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div style="font-size: 36px; color: #336791; margin-bottom: 15px;">
                            <i class="fas fa-database"></i>
                        </div>
                        <h5>MySQL</h5>
                        <p class="text-muted text-sm">Relational database</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div style="font-size: 36px; color: #7952B3; margin-bottom: 15px;">
                            <i class="fab fa-bootstrap"></i>
                        </div>
                        <h5>Bootstrap 5</h5>
                        <p class="text-muted text-sm">Responsive UI framework</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div style="font-size: 36px; color: #F7DF1E; margin-bottom: 15px;">
                            <i class="fab fa-js"></i>
                        </div>
                        <h5>JavaScript</h5>
                        <p class="text-muted text-sm">Frontend interactivity</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Info -->
    <section class="py-5 bg-light rounded-3 p-5 mt-5" data-aos="fade-up">
        <h2 class="text-center mb-4 fw-bold">
            <i class="fas fa-users"></i> Our Team Roles
        </h2>

        <div class="row g-4 mt-3">
            <div class="col-md-3 text-center">
                <h5 class="mb-2">Network Engineer</h5>
                <p class="text-muted text-sm">LAN setup, Router configuration, IP management</p>
            </div>

            <div class="col-md-3 text-center">
                <h5 class="mb-2">Frontend Developer</h5>
                <p class="text-muted text-sm">UI Design, HTML/CSS, User Interface</p>
            </div>

            <div class="col-md-3 text-center">
                <h5 class="mb-2">Backend Developer</h5>
                <p class="text-muted text-sm">PHP Logic, Database Design, APIs</p>
            </div>

            <div class="col-md-3 text-center">
                <h5 class="mb-2">DevOps Engineer</h5>
                <p class="text-muted text-sm">IIS Hosting, Server Setup, Deployment</p>
            </div>
        </div>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
