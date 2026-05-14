<?php
// ============================================
// Main Entry Point - index.php
// ============================================

ob_start(); // Enable output buffering for header redirects
require_once __DIR__ . '/config/database.php';

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Allowed pages
$allowed_pages = ['home', 'about', 'contact', 'level', 'level_form', 'level_delete', 'studies', 'studies_form', 'studies_delete', 'login'];

// Validate page
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Pages that require login
$protected_pages = ['level', 'level_form', 'level_delete', 'studies', 'studies_form', 'studies_delete'];

// Redirect to login if accessing protected page without auth
if (in_array($page, $protected_pages) && !isLoggedIn()) {
    $_SESSION['flash_message'] = 'Anda harus login terlebih dahulu untuk mengakses halaman ini.';
    $_SESSION['flash_type'] = 'warning';
    header('Location: ' . $base_url . '?page=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal Home Page - Portfolio dan informasi personal">
    <title>MyPortfolio - Personal Home Page</title>
    
    <!-- Bootswatch Darkly Theme (Bootstrap 5) -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/darkly/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= $base_url ?>assets/css/custom.css" rel="stylesheet">
</head>
<body>
    <!-- Background Particles -->
    <div class="bg-particles"></div>
    
    <!-- Header Carousel -->
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <!-- Navigation Menu -->
    <?php include __DIR__ . '/includes/menu.php'; ?>
    
    <!-- Main Container -->
    <div class="container mt-4 mb-4">
        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-glass alert-<?= $_SESSION['flash_type'] ?? 'info' ?> alert-dismissible fade show animate-fade-in" role="alert">
                <i class="bi bi-<?= ($_SESSION['flash_type'] ?? 'info') == 'success' ? 'check-circle' : (($_SESSION['flash_type'] ?? 'info') == 'danger' ? 'exclamation-triangle' : 'info-circle') ?>-fill me-2"></i>
                <?= $_SESSION['flash_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
        <?php endif; ?>
        
        <div class="row">
            <!-- Sidebar (3 Grid) -->
            <div class="col-lg-3 col-md-4 mb-4">
                <?php include __DIR__ . '/includes/sidebar.php'; ?>
            </div>
            
            <!-- Main Content (9 Grid) -->
            <div class="col-lg-9 col-md-8">
                <div class="main-content animate-fade-in">
                    <?php
                    $page_file = __DIR__ . '/pages/' . $page . '.php';
                    if (file_exists($page_file)) {
                        include $page_file;
                    } else {
                        echo '<div class="empty-state">
                            <i class="bi bi-exclamation-circle"></i>
                            <h5>Halaman tidak ditemukan</h5>
                            <p>Halaman yang Anda cari tidak ada.</p>
                            <a href="' . $base_url . '" class="btn btn-gradient-primary">
                                <i class="bi bi-house me-2"></i>Kembali ke Home
                            </a>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>
