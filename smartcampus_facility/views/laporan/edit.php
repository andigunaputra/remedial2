<?php $pageTitle = 'Edit Laporan'; $page = 'laporan'; ?>
<?php require_once __DIR__ . '/../layout_header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-pencil"></i> Edit Laporan Kerusakan</h4>
    <a href="<?= BASE_URL ?>index.php?page=laporan&action=index" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>index.php?page=laporan&action=update" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $laporan['id'] ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Lokasi Fasilitas</label>
                    <select name="lokasi_fasilitas" class="form-select" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach (['Gedung A','Ruang Kelas','Laboratorium','Perpustakaan','Kantin','Toilet','Lainnya'] as $loc): ?>
                            <option value="<?= $loc ?>" <?= $laporan['lokasi_fasilitas']==$loc ? 'selected' : '' ?>><?= $loc ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Waktu Laporan</label>
                    <input type="datetime-local" name="waktu_laporan" class="form-control" required
                        value="<?= date('Y-m-d\TH:i', strtotime($laporan['waktu_laporan'])) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Fasilitas Rusak</label>
                    <input type="number" name="jumlah_fasilitas_rusak" class="form-control" min="1" required
                        value="<?= $laporan['jumlah_fasilitas_rusak'] ?>">
                    <div class="form-text">1-2: Ringan | 3-5: Sedang | >5: Berat (otomatis)</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Foto Bukti <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                    <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png">
                    <?php if ($laporan['foto_bukti']): ?>
                        <div class="mt-1">
                            <small class="text-muted">File saat ini: </small>
                            <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($laporan['foto_bukti']) ?>" target="_blank">
                                <?= htmlspecialchars($laporan['foto_bukti']) ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi Kerusakan</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($laporan['deskripsi']) ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update Laporan</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout_footer.php'; ?>
