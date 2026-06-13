<?php $pageTitle = 'Dashboard'; $page = 'dashboard'; ?>
<?php require_once __DIR__ . '/../layout_header.php'; ?>

<h4 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Laporan Kerusakan</h4>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h2 class="fw-bold"><?= $stats['total'] ?></h2>
                <p class="mb-0">Total Laporan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h2 class="fw-bold"><?= $stats['ringan'] ?></h2>
                <p class="mb-0">Status Ringan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h2 class="fw-bold"><?= $stats['sedang'] ?></h2>
                <p class="mb-0">Status Sedang</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h2 class="fw-bold"><?= $stats['berat'] ?></h2>
                <p class="mb-0">Status Berat</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Laporan Terbaru</strong>
        <a href="<?= BASE_URL ?>index.php?page=laporan&action=index" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Jml Rusak</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stats['terbaru'])): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada laporan</td></tr>
                <?php else: ?>
                    <?php foreach ($stats['terbaru'] as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l['lokasi_fasilitas']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($l['waktu_laporan'])) ?></td>
                            <td><?= $l['jumlah_fasilitas_rusak'] ?></td>
                            <td>
                                <?php
                                $badgeClass = ['Ringan'=>'success','Sedang'=>'warning','Berat'=>'danger'];
                                $bc = $badgeClass[$l['status_kerusakan']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $bc ?>"><?= $l['status_kerusakan'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layout_footer.php'; ?>
