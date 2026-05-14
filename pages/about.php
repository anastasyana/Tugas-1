<!-- ============================================
     About Me Page - Bootstrap Accordion
     ============================================ -->
<div class="animate-fade-in">
    <h2 class="page-title"><i class="bi bi-person"></i> About Me</h2>
    <hr class="section-divider">
    
    <div class="accordion accordion-custom" id="aboutAccordion">
        <!-- Hobby -->
        <div class="accordion-item animate-fade-in delay-1">
            <h2 class="accordion-header" id="headingHobby">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobby" aria-expanded="true" aria-controls="collapseHobby">
                    <i class="bi bi-controller me-3" style="font-size: 1.3rem; color: #667eea;"></i>
                    Hobby
                </button>
            </h2>
            <div id="collapseHobby" class="accordion-collapse collapse show" aria-labelledby="headingHobby" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="me-3" style="font-size: 1.5rem; color: #667eea;">
                                    <i class="bi bi-laptop"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Coding & Programming</h6>
                                    <p class="text-muted small mb-0">Saya senang menulis kode dan membuat aplikasi web. Bahasa pemrograman favorit saya adalah PHP dan JavaScript.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="me-3" style="font-size: 1.5rem; color: #f5576c;">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Membaca Buku</h6>
                                    <p class="text-muted small mb-0">Saya suka membaca buku untuk menambah wawasan dan pengetahuan. Genre favorit saya adalah pengembangan diri</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="me-3" style="font-size: 1.5rem; color: #00f2fe;">
                                    <i class="bi bi-music-note-beamed"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Mendengar Musik</h6>
                                    <p class="text-muted small mb-0">Saya suka mendengarkan lagu dari Nadin Amizah karena liriknya puitis, suaranya lembut, dan lagunya membuat saya merasa lebih tenang dan nyaman.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <div class="me-3" style="font-size: 1.5rem; color: #f093fb;">
                                    <i class="bi bi-camera"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Photography</h6>
                                    <p class="text-muted small mb-0">Saya suka mengabadikan momen indah melalui fotografi, terutama landscape dan street photography.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Favorite Menu -->
        <div class="accordion-item animate-fade-in delay-2">
            <h2 class="accordion-header" id="headingFavMenu">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFavMenu" aria-expanded="false" aria-controls="collapseFavMenu">
                    <i class="bi bi-cup-hot me-3" style="font-size: 1.3rem; color: #f5576c;"></i>
                    Favorite Menu
                </button>
            </h2>
            <div id="collapseFavMenu" class="accordion-collapse collapse" aria-labelledby="headingFavMenu" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🍜</div>
                                <h6 class="text-white fw-bold">Mie Ayam</h6>
                                <small class="text-muted">Makanan favorit yang selalu bikin semangat!</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🍚</div>
                                <h6 class="text-white fw-bold">Nasi Goreng</h6>
                                <small class="text-muted">Comfort food yang gak pernah gagal!</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">☕</div>
                                <h6 class="text-white fw-bold">Kopi Susu</h6>
                                <small class="text-muted">Minuman favorit saat coding!</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🍰</div>
                                <h6 class="text-white fw-bold">Cheesecake</h6>
                                <small class="text-muted">Dessert favorit untuk mood booster!</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🥤</div>
                                <h6 class="text-white fw-bold">Thai Tea</h6>
                                <small class="text-muted">Minuman segar yang selalu hits!</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="glass-card p-3 text-center">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🍕</div>
                                <h6 class="text-white fw-bold">Pizza</h6>
                                <small class="text-muted">Perfect food untuk nonton film!</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pengalaman Organisasi -->
        <div class="accordion-item animate-fade-in delay-3">
            <h2 class="accordion-header" id="headingOrganisasi">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrganisasi" aria-expanded="false" aria-controls="collapseOrganisasi">
                    <i class="bi bi-people me-3" style="font-size: 1.3rem; color: #00f2fe;"></i>
                    Pengalaman Organisasi
                </button>
            </h2>
            <div id="collapseOrganisasi" class="accordion-collapse collapse" aria-labelledby="headingOrganisasi" data-bs-parent="#aboutAccordion">
                <div class="accordion-body">
                    <div class="timeline">
                        <!-- Organisasi 1 -->
                        <div class="d-flex mb-4">
                            <div class="me-3 text-center" style="min-width: 60px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 50px; height: 50px; background: var(--primary-gradient);">
                                    <i class="bi bi-people-fill text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">OSIS SMA</h6>
                                <span class="badge badge-gradient mb-2">2022 - 2025</span>
                                <p class="text-muted small mb-0">Menjabat sebagai anggota divisi Humas OSIS. Bertanggung jawab dalam publikasi kegiatan, mengelola media sosial, menampung aspirasi siswa, dan menyebarkan informasi.</p>
                            </div>
                        </div>
                        <!-- Organisasi 2 -->
                        <div class="d-flex mb-4">
                            <div class="me-3 text-center" style="min-width: 60px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 50px; height: 50px; background: var(--secondary-gradient);">
                                    <i class="bi bi-code-square text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Himpunan Mahasiswa Informatika</h6>
                                <span class="badge badge-gradient mb-2">2025 - Sekarang</span>
                                <p class="text-muted small mb-0">Aktif sebagai anggota divisi Kaderisasi. menyiapkan, membina, dan mengembangkan sumber daya mahasiswa agar menjadi individu yang aktif, berintegritas, serta siap melanjutkan estafet kepengurusan. </p>
                            </div>
                        </div>
                        <!-- Organisasi 3 -->
                        <div class="d-flex mb-4">
                            <div class="me-3 text-center" style="min-width: 60px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 50px; height: 50px; background: var(--accent-gradient);">
                                    <i class="bi bi-globe text-dark"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1">Teshpa</h6>
                                <span class="badge badge-gradient mb-2">2025 - Sekarang</span>
                                <p class="text-muted small mb-0">Sebagai staff divisi massa. Fokus mengelola, mengerahkan, dan menggerakkan orang banyak (massa/peserta) untuk hadir atau berpartisipasi dalam suatu kegiatan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
