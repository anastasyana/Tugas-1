<!-- ============================================
     Sidebar - Bootstrap List Group (3 Grid)
     ============================================ -->
<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<aside class="sidebar-custom animate-slide-left">
    <div class="glass-card p-3 mb-3">
        <h6 class="text-uppercase text-muted small fw-bold mb-3 px-2">
            <i class="bi bi-grid-3x3-gap me-2"></i>Navigation
        </h6>
        <div class="list-group list-group-flush">
            <a href="<?= $base_url ?>?page=home" class="list-group-item list-group-item-action <?= $current_page == 'home' ? 'active' : '' ?>" id="sidebar-home">
                <i class="bi bi-house-door"></i> Home
            </a>
            <a href="<?= $base_url ?>?page=about" class="list-group-item list-group-item-action <?= $current_page == 'about' ? 'active' : '' ?>" id="sidebar-about">
                <i class="bi bi-person"></i> About Me
            </a>
            <a href="<?= $base_url ?>?page=contact" class="list-group-item list-group-item-action <?= $current_page == 'contact' ? 'active' : '' ?>" id="sidebar-contact">
                <i class="bi bi-envelope"></i> Contact Me
            </a>
        </div>
    </div>
    
    <div class="glass-card p-3 mb-3">
        <h6 class="text-uppercase text-muted small fw-bold mb-3 px-2">
            <i class="bi bi-mortarboard me-2"></i>My Studies
        </h6>
        <div class="list-group list-group-flush">
            <a href="<?= $base_url ?>?page=level" class="list-group-item list-group-item-action <?= ($current_page == 'level' || $current_page == 'level_form') ? 'active' : '' ?>" id="sidebar-level">
                <i class="bi bi-layers"></i> Level
            </a>
            <a href="<?= $base_url ?>?page=studies" class="list-group-item list-group-item-action <?= ($current_page == 'studies' || $current_page == 'studies_form') ? 'active' : '' ?>" id="sidebar-studies">
                <i class="bi bi-book"></i> Studies
            </a>
        </div>
    </div>
    
    <?php if (isLoggedIn()): ?>
    <div class="glass-card p-3">
        <h6 class="text-uppercase text-muted small fw-bold mb-3 px-2">
            <i class="bi bi-shield-check me-2"></i>Account
        </h6>
        <div class="list-group list-group-flush">
            <div class="list-group-item d-flex align-items-center" style="background: rgba(102, 126, 234, 0.1); border: 1px solid rgba(102, 126, 234, 0.2); border-radius: 10px !important;">
                <div class="user-avatar me-2" style="width: 32px; height: 32px; background: var(--primary-gradient); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700;">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                </div>
                <div>
                    <small class="d-block text-white fw-medium"><?= htmlspecialchars($_SESSION['nama']) ?></small>
                    <small class="text-muted"><?= htmlspecialchars($_SESSION['role']) ?></small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</aside>
