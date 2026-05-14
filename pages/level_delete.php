<?php
// ============================================
// Level Delete
// ============================================

if (!isset($_GET['id'])) {
    $_SESSION['flash_message'] = 'ID level tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ' . $base_url . '?page=level');
    exit;
}

try {
    // Check if level is being used in studies
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM studies WHERE idlevel = ?");
    $stmt->execute([$_GET['id']]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        $_SESSION['flash_message'] = 'Level tidak bisa dihapus karena masih digunakan oleh ' . $count . ' data studies.';
        $_SESSION['flash_type'] = 'warning';
    } else {
        $stmt = $pdo->prepare("DELETE FROM level WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['flash_message'] = 'Level berhasil dihapus!';
            $_SESSION['flash_type'] = 'success';
        } else {
            $_SESSION['flash_message'] = 'Data level tidak ditemukan.';
            $_SESSION['flash_type'] = 'danger';
        }
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = 'Terjadi kesalahan: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'danger';
}

header('Location: ' . $base_url . '?page=level');
exit;
?>
