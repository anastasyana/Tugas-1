<!-- ============================================
     Level Page - CRUD Read/List
     ============================================ -->
<?php
// Fetch all levels
$stmt = $pdo->query("SELECT * FROM level ORDER BY id ASC");
$levels = $stmt->fetchAll();
?>

<div class="animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0"><i class="bi bi-layers"></i> Level Pendidikan</h2>
        <a href="<?= $base_url ?>?page=level_form" class="btn btn-gradient-primary" id="btn-add-level">
            <i class="bi bi-plus-circle me-1"></i> Tambah Level
        </a>
    </div>
    <hr class="section-divider">
    
    <div class="glass-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-custom mb-0" id="table-level">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>ID</th>
                        <th>Nama Level</th>
                        <th style="width: 180px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($levels) > 0): ?>
                        <?php $no = 1; foreach ($levels as $level): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge badge-gradient"><?= $level['id'] ?></span></td>
                            <td class="fw-medium"><?= htmlspecialchars($level['nama']) ?></td>
                            <td class="text-center">
                                <a href="<?= $base_url ?>?page=level_form&id=<?= $level['id'] ?>" class="btn btn-gradient-accent btn-sm me-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="<?= $base_url ?>?page=level_delete&id=<?= $level['id'] ?>" class="btn btn-gradient-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus level ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state py-4">
                                    <i class="bi bi-layers d-block" style="font-size: 2rem; opacity: 0.3;"></i>
                                    <p class="mb-0 mt-2">Belum ada data level.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
