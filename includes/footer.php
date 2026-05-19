<?php
/**
 * Footer Component
 */
?>
    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4">
                    <h5 class="mb-3">
                        <i class="fas fa-cube"></i> TechHub Inventory
                    </h5>
                    <p class="text-muted">Your trusted platform for managing inventory and orders on a local network.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>/index.php?page=home">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/index.php?page=about">About Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/index.php?page=inventory">Products</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Contact</h5>
                    <p class="text-muted">
                        Email: support@techhub.local<br>
                        Phone: +1 (555) 123-4567
                    </p>
                </div>
            </div>
            <hr>
            <div class="text-center py-3">
                <p class="text-muted mb-0">&copy; 2026 TechHub Inventory Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="/iti-project/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init();

        // Alert auto-hide
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
