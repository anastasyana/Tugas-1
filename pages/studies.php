<!-- ============================================
     Studies Page - CRUD Read/List
     ============================================ -->
<?php
// Fetch all studies with level name
$stmt = $pdo->query("
    SELECT s.*, l.nama as level_nama 
    FROM studies s 
    LEFT JOIN level l ON s.idlevel = l.id 
    ORDER BY s.id ASC
");
$studies = $stmt->fetchAll();
?>

<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0"><i class="bi bi-book"></i> Studies</h2>
        <a href="<?= $base_url ?>?page=studies_form" class="btn btn-gradient-primary" id="btn-add-study">
            <i class="bi bi-plus-circle me-1"></i> Tambah Studies
        </a>
    </div>
    <hr class="section-divider">
    
    <div class="glass-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="table-studies">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Foto</th>
                        <th>Nama Sekolah/Institusi</th>
                        <th>Level</th>
                        <th>Keterangan</th>
                        <th>Tahun Lulus</th>
                        <th style="width: 180px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($studies) > 0): ?>
                        <?php $no = 1; foreach ($studies as $study): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if ($study['foto_sekolah'] && file_exists(__DIR__ . '/../uploads/' . $study['foto_sekolah'])): ?>
                                    <img src="<?= $base_url ?>uploads/<?= htmlspecialchars($study['foto_sekolah']) ?>" 
                                         class="study-photo" alt="Foto Sekolah">
                                <?php else: ?>
                                    <div class="study-photo d-flex align-items-center justify-content-center" 
                                         style="background: rgba(102,126,234,0.1); border: 2px dashed rgba(102,126,234,0.3);">
                                        <i class="bi bi-building" style="font-size: 1.5rem; color: rgba(102,126,234,0.5);"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($study['nama']) ?></td>
                            <td><span class="badge badge-gradient"><?= htmlspecialchars($study['level_nama'] ?? '-') ?></span></td>
                            <td>
                                <small class="text-muted"><?= htmlspecialchars(mb_strimwidth($study['keterangan'] ?? '-', 0, 60, '...')) ?></small>
                            </td>
                            <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($study['tahun_lulus'] ?? '-') ?></span></td>
                            <td class="text-center">
                                <a href="<?= $base_url ?>?page=studies_form&id=<?= $study['id'] ?>" class="btn btn-gradient-accent btn-sm me-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= $base_url ?>?page=studies_delete&id=<?= $study['id'] ?>" class="btn btn-gradient-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data studies ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state py-4">
                                    <i class="bi bi-book d-block" style="font-size: 2rem; opacity: 0.3;"></i>
                                    <p class="mb-0 mt-2">Belum ada data studies.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
