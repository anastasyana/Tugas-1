<!-- ============================================
     Home Page - Bootstrap Horizontal Card
     ============================================ -->
<div class="animate-fade-in">
    <h2 class="page-title"><i class="bi bi-house-door"></i> Home</h2>
    <hr class="section-divider">
    
    <!-- Profile Card Horizontal -->
    <div class="card profile-card mb-4">
        <div class="row g-0">
            <!-- Photo Section -->
            <div class="col-md-4">
                <img src="foto/foto provil.jpeg" 
                     class="profile-img rounded-start" 
                     alt="Profile Photo">
            </div>
            <!-- Body Section -->
            <div class="col-md-8">
                <div class="card-body d-flex flex-column justify-content-center h-100">
                    <div class="mb-3">
                        <span class="badge badge-role mb-2">
                            <i class="bi bi-star-fill me-1"></i>Web Developer
                        </span>
                    </div>
                    <h3 class="card-title mb-3">Anastasya Nadhia Amelia</h3>
                    <p class="card-text" style="color: rgba(255,255,255,0.7); line-height: 1.8;">
                        Halo! Saya adalah seorang mahasiswa yang memiliki passion di bidang teknologi dan pemrograman. 
                        Saya senang belajar hal-hal baru dan mengeksplorasi berbagai teknologi terkini. 
                        Website ini adalah halaman personal saya untuk berbagi informasi tentang diri saya, 
                        perjalanan pendidikan, dan cara menghubungi saya.
                    </p>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <span class="badge bg-dark border border-secondary px-3 py-2">
                            <i class="bi bi-geo-alt me-1"></i> Depok, Indonesia
                        </span>
                        <span class="badge bg-dark border border-secondary px-3 py-2">
                            <i class="bi bi-mortarboard me-1"></i> Mahasiswa
                        </span>
                        <span class="badge bg-dark border border-secondary px-3 py-2">
                            <i class="bi bi-code-slash me-1"></i> PHP, JavaScript
                        </span>
                        <span class="badge bg-dark border border-secondary px-3 py-2">
                            <i class="bi bi-heart me-1"></i> Tech Enthusiast
                        </span>
                    </div>
                    <div class="mt-4">
                        <a href="<?= $base_url ?>?page=about" class="btn btn-gradient-primary me-2">
                            <i class="bi bi-person me-1"></i> About Me
                        </a>
                        <a href="<?= $base_url ?>?page=contact" class="btn btn-gradient-accent">
                            <i class="bi bi-envelope me-1"></i> Contact Me
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="glass-card p-4 text-center">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-mortarboard" style="color: #667eea;"></i>
                </div>
                <h4 class="fw-bold text-white mb-1">5+</h4>
                <small class="text-muted">Jenjang Pendidikan</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-code-slash" style="color: #f5576c;"></i>
                </div>
                <h4 class="fw-bold text-white mb-1">10+</h4>
                <small class="text-muted">Skill & Teknologi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-trophy" style="color: #00f2fe;"></i>
                </div>
                <h4 class="fw-bold text-white mb-1">3+</h4>
                <small class="text-muted">Pengalaman Organisasi</small>
            </div>
        </div>
    </div>
</div>
