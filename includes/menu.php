<!-- ============================================
     Menu - Bootstrap Navbar (12 Grid)
     ============================================ -->
<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_url ?>">
            <i class="bi bi-person-circle me-2"></i>MyPortfolio
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'home' ? 'active' : '' ?>" href="<?= $base_url ?>?page=home" id="nav-home">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>
                
                <!-- About Me -->
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'about' ? 'active' : '' ?>" href="<?= $base_url ?>?page=about" id="nav-about">
                        <i class="bi bi-person me-1"></i>About Me
                    </a>
                </li>
                
                <!-- Contact Me -->
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'contact' ? 'active' : '' ?>" href="<?= $base_url ?>?page=contact" id="nav-contact">
                        <i class="bi bi-envelope me-1"></i>Contact Me
                    </a>
                </li>
                
                <!-- My Studies (Dropdown) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($current_page, ['level', 'studies', 'level_form', 'studies_form']) ? 'active' : '' ?>" href="#" id="navStudiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-mortarboard me-1"></i>My Studies
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navStudiesDropdown">
                        <li>
                            <a class="dropdown-item <?= $current_page == 'level' || $current_page == 'level_form' ? 'active' : '' ?>" href="<?= $base_url ?>?page=level">
                                <i class="bi bi-layers me-2"></i>Level
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= $current_page == 'studies' || $current_page == 'studies_form' ? 'active' : '' ?>" href="<?= $base_url ?>?page=studies">
                                <i class="bi bi-book me-2"></i>Studies
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Login / User Info -->
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle p-0" href="#" id="navUserDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-badge">
                                <span class="user-avatar">
                                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                                </span>
                                <span class="text-white fw-medium"><?= htmlspecialchars($_SESSION['nama']) ?></span>
                                <span class="badge badge-gradient"><?= htmlspecialchars($_SESSION['role']) ?></span>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navUserDropdown">
                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    <i class="bi bi-person-check me-1"></i>Login sebagai: <?= htmlspecialchars($_SESSION['username']) ?>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color: var(--glass-border);"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= $base_url ?>auth/logout.php" id="nav-logout">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a class="nav-link <?= $current_page == 'login' ? 'active' : '' ?>" href="<?= $base_url ?>?page=login" id="nav-login">
                            <span class="btn btn-gradient-primary btn-sm px-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
