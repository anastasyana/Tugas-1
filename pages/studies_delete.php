<?php
// ============================================
// Studies Delete
// ============================================

if (!isset($_GET['id'])) {
    $_SESSION['flash_message'] = 'ID studies tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ' . $base_url . '?page=studies');
    exit;
}

try {
    // Get study data first (to delete photo)
    $stmt = $pdo->prepare("SELECT foto_sekolah FROM studies WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $study = $stmt->fetch();
    
    if ($study) {
        // Delete photo file if exists
        if ($study['foto_sekolah']) {
            $photo_path = __DIR__ . '/../uploads/' . $study['foto_sekolah'];
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }
        }
        
        // Delete record
        $stmt = $pdo->prepare("DELETE FROM studies WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        
        $_SESSION['flash_message'] = 'Data studies berhasil dihapus!';
        $_SESSION['flash_type'] = 'success';
    } else {
        $_SESSION['flash_message'] = 'Data studies tidak ditemukan.';
        $_SESSION['flash_type'] = 'danger';
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = 'Terjadi kesalahan: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'danger';
}

header('Location: ' . $base_url . '?page=studies');
exit;
?>
