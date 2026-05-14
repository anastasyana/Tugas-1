<!-- ============================================
     Studies Form - Create & Update
     ============================================ -->
<?php
$is_edit = false;
$study_data = ['id' => '', 'nama' => '', 'idlevel' => '', 'keterangan' => '', 'tahun_lulus' => '', 'foto_sekolah' => ''];

// Check if editing
if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM studies WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $study_data = $stmt->fetch();
    
    if (!$study_data) {
        $_SESSION['flash_message'] = 'Data studies tidak ditemukan.';
        $_SESSION['flash_type'] = 'danger';
        header('Location: ' . $base_url . '?page=studies');
        exit;
    }
}

// Fetch levels for dropdown
$stmt = $pdo->query("SELECT * FROM level ORDER BY id ASC");
$levels = $stmt->fetchAll();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $idlevel = $_POST['idlevel'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = trim($_POST['tahun_lulus'] ?? '');
    
    if (empty($nama)) {
        $error = 'Nama sekolah/institusi harus diisi!';
    } elseif (empty($idlevel)) {
        $error = 'Level harus dipilih!';
    } else {
        try {
            // Handle file upload
            $foto_sekolah = $study_data['foto_sekolah'] ?? null;
            
            if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../uploads/';
                
                // Create upload directory if not exists
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
                $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (!in_array($file_ext, $allowed_ext)) {
                    $error = 'Format file tidak valid! Hanya jpg, jpeg, png, gif, webp yang diperbolehkan.';
                } elseif ($_FILES['foto_sekolah']['size'] > 5 * 1024 * 1024) {
                    $error = 'Ukuran file terlalu besar! Maksimal 5MB.';
                } else {
                    $new_filename = 'study_' . time() . '_' . uniqid() . '.' . $file_ext;
                    
                    if (move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $upload_dir . $new_filename)) {
                        // Delete old file if editing
                        if ($is_edit && $study_data['foto_sekolah'] && file_exists($upload_dir . $study_data['foto_sekolah'])) {
                            unlink($upload_dir . $study_data['foto_sekolah']);
                        }
                        $foto_sekolah = $new_filename;
                    } else {
                        $error = 'Gagal mengupload file!';
                    }
                }
            }
            
            if (!isset($error)) {
                if ($is_edit) {
                    $stmt = $pdo->prepare("UPDATE studies SET nama = ?, idlevel = ?, keterangan = ?, tahun_lulus = ?, foto_sekolah = ? WHERE id = ?");
                    $stmt->execute([$nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah, $_GET['id']]);
                    $_SESSION['flash_message'] = 'Data studies berhasil diupdate!';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah]);
                    $_SESSION['flash_message'] = 'Data studies berhasil ditambahkan!';
                }
                $_SESSION['flash_type'] = 'success';
                header('Location: ' . $base_url . '?page=studies');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>

<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">
            <i class="bi bi-<?= $is_edit ? 'pencil-square' : 'plus-circle' ?>"></i> 
            <?= $is_edit ? 'Edit Studies' : 'Tambah Studies' ?>
        </h2>
        <a href="<?= $base_url ?>?page=studies" class="btn btn-gradient-accent" id="btn-back-studies">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <hr class="section-divider">
    
    <?php if (isset($error)): ?>
        <div class="alert alert-glass alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="glass-card p-4">
        <form method="POST" enctype="multipart/form-data" class="form-custom" id="form-studies">
            <div class="row g-4">
                <!-- Nama -->
                <div class="col-md-6">
                    <label for="nama" class="form-label">
                        <i class="bi bi-building me-1"></i> Nama Sekolah / Institusi
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama" 
                           value="<?= htmlspecialchars($study_data['nama'] ?? $_POST['nama'] ?? '') ?>" 
                           placeholder="Contoh: SDN 01 Jakarta" required>
                </div>
                
                <!-- Level -->
                <div class="col-md-6">
                    <label for="idlevel" class="form-label">
                        <i class="bi bi-layers me-1"></i> Level Pendidikan
                    </label>
                    <select class="form-select" id="idlevel" name="idlevel" required>
                        <option value="">-- Pilih Level --</option>
                        <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id'] ?>" 
                                <?= ($study_data['idlevel'] ?? $_POST['idlevel'] ?? '') == $level['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Tahun Lulus -->
                <div class="col-md-6">
                    <label for="tahun_lulus" class="form-label">
                        <i class="bi bi-calendar-event me-1"></i> Tahun Lulus
                    </label>
                    <input type="text" class="form-control" id="tahun_lulus" name="tahun_lulus" 
                           value="<?= htmlspecialchars($study_data['tahun_lulus'] ?? $_POST['tahun_lulus'] ?? '') ?>" 
                           placeholder="Contoh: 2020" maxlength="10">
                </div>
                
                <!-- Foto Sekolah -->
                <div class="col-md-6">
                    <label for="foto_sekolah" class="form-label">
                        <i class="bi bi-image me-1"></i> Foto Sekolah
                    </label>
                    <input type="file" class="form-control" id="foto_sekolah" name="foto_sekolah" 
                           accept="image/jpeg,image/png,image/gif,image/webp">
                    <div class="form-text text-muted mt-1">Format: JPG, PNG, GIF, WebP. Maks: 5MB</div>
                    
                    <?php if ($is_edit && $study_data['foto_sekolah'] && file_exists(__DIR__ . '/../uploads/' . $study_data['foto_sekolah'])): ?>
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Foto saat ini:</small>
                            <img src="<?= $base_url ?>uploads/<?= htmlspecialchars($study_data['foto_sekolah']) ?>" 
                                 class="img-preview" alt="Current Photo">
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Keterangan -->
                <div class="col-12">
                    <label for="keterangan" class="form-label">
                        <i class="bi bi-card-text me-1"></i> Keterangan
                    </label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="4" 
                              placeholder="Deskripsi tentang sekolah/institusi..."><?= htmlspecialchars($study_data['keterangan'] ?? $_POST['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
            
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-gradient-primary" id="btn-submit-studies">
                    <i class="bi bi-check-circle me-1"></i> <?= $is_edit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="<?= $base_url ?>?page=studies" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
