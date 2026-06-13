<?php $pageTitle = 'Daftar Laporan'; $page = 'laporan'; ?>
<?php require_once __DIR__ . '/../layout_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-file-earmark-text"></i> Daftar Laporan Kerusakan</h4>
    <a href="<?= BASE_URL ?>index.php?page=laporan&action=create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Laporan
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <?php $msgs = ['created'=>'Laporan berhasil ditambahkan.','updated'=>'Laporan berhasil diperbarui.','deleted'=>'Laporan berhasil dihapus.']; ?>
    <div class="alert alert-success"><?= $msgs[$_GET['msg']] ?? '' ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Jml Rusak</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($laporans)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan. <a href="<?= BASE_URL ?>index.php?page=laporan&action=create">Tambah sekarang</a></td></tr>
                <?php else: ?>
                    <?php foreach ($laporans as $i => $l): ?>
                        <?php $badgeClass = ['Ringan'=>'success','Sedang'=>'warning','Berat'=>'danger']; $bc = $badgeClass[$l['status_kerusakan']] ?? 'secondary'; ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars($l['lokasi_fasilitas']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($l['waktu_laporan'])) ?></td>
                            <td><?= $l['jumlah_fasilitas_rusak'] ?></td>
                            <td><span class="badge bg-<?= $bc ?>"><?= $l['status_kerusakan'] ?></span></td>
                            <td>
                                <?php if ($l['foto_bukti']): ?>
                                    <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($l['foto_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-image"></i> Lihat
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>index.php?page=laporan&action=edit&id=<?= $l['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>index.php?page=laporan&action=delete&id=<?= $l['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus laporan ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layout_footer.php'; ?>
