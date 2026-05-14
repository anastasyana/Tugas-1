<!-- ============================================
     Level Form - Create & Update
     ============================================ -->
<?php
$is_edit = false;
$level_data = ['id' => '', 'nama' => ''];

// Check if editing
if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM level WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $level_data = $stmt->fetch();
    
    if (!$level_data) {
        $_SESSION['flash_message'] = 'Data level tidak ditemukan.';
        $_SESSION['flash_type'] = 'danger';
        header('Location: ' . $base_url . '?page=level');
        exit;
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    
    if (empty($nama)) {
        $error = 'Nama level harus diisi!';
    } else {
        try {
            if ($is_edit) {
                $stmt = $pdo->prepare("UPDATE level SET nama = ? WHERE id = ?");
                $stmt->execute([$nama, $_GET['id']]);
                $_SESSION['flash_message'] = 'Level berhasil diupdate!';
            } else {
                $stmt = $pdo->prepare("INSERT INTO level (nama) VALUES (?)");
                $stmt->execute([$nama]);
                $_SESSION['flash_message'] = 'Level berhasil ditambahkan!';
            }
            $_SESSION['flash_type'] = 'success';
            header('Location: ' . $base_url . '?page=level');
            exit;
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
            <?= $is_edit ? 'Edit Level' : 'Tambah Level' ?>
        </h2>
        <a href="<?= $base_url ?>?page=level" class="btn btn-gradient-accent" id="btn-back-level">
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
        <form method="POST" class="form-custom" id="form-level">
            <div class="mb-4">
                <label for="nama" class="form-label">
                    <i class="bi bi-tag me-1"></i> Nama Level
                </label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="<?= htmlspecialchars($level_data['nama'] ?? $_POST['nama'] ?? '') ?>" 
                       placeholder="Contoh: TK, SD, SMP, SMA, S1..." required>
                <div class="form-text text-muted mt-1">Masukkan nama jenjang pendidikan</div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-gradient-primary" id="btn-submit-level">
                    <i class="bi bi-check-circle me-1"></i> <?= $is_edit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="<?= $base_url ?>?page=level" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
