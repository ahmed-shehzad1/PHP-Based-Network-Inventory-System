<?php
/**
 * 404 Error Page
 */

$page_title = 'Page Not Found';
include ROOT_PATH . '/includes/header.php';
?>

<div class="container py-5">
    <div class="text-center">
        <h1 class="display-1 fw-bold" style="font-size: 100px; color: var(--primary);">404</h1>
        <h2 class="mb-4">Page Not Found</h2>
        <p class="lead text-muted mb-4">Sorry, the page you're looking for doesn't exist or has been moved.</p>
        
        <div class="mt-5">
            <a href="<?php echo BASE_URL; ?>/index.php?page=home" class="btn btn-primary btn-lg me-3">
                <i class="fas fa-home"></i> Go Home
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-arrow-left"></i> Go Back
            </a>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
