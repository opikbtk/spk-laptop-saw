<?php
/**
 * Halaman Daftar Kriteria
 * Menampilkan semua kriteria beserta bobot dan tipenya
 */

session_start();
require_once '../config/database.php';

$page_title = 'Kriteria';

// Ambil semua kriteria
$result       = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
$total_bobot  = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(bobot) FROM kriteria"))[0] ?? 0;
$status_bobot = abs($total_bobot - 100) < 0.01;

include '../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="page-header-icon"><i class="bi bi-sliders"></i></div>
                <div>
                    <h1 class="mb-0">Data Kriteria</h1>
                    <p>Kelola kriteria penilaian, bobot, dan tipe (benefit/cost)</p>
                </div>
            </div>
            <a href="create.php" class="btn btn-light fw-semibold">
                <i class="bi bi-plus-circle me-2"></i> Tambah Kriteria
            </a>
        </div>
    </div>

    <!-- Status Bobot -->
    <div class="alert <?= $status_bobot ? 'alert-success' : 'alert-warning' ?> mb-4 d-flex align-items-center">
        <i class="bi <?= $status_bobot ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2 fs-5"></i>
        <div>
            <strong>Total Bobot: <?= number_format($total_bobot, 2) ?>%</strong>
            <?php if ($status_bobot): ?>
                — Total bobot sudah tepat 100%. Perhitungan SAW dapat dilakukan.
            <?php else: ?>
                — Total bobot harus tepat <strong>100%</strong> agar perhitungan SAW akurat.
                Sisa: <?= number_format(100 - $total_bobot, 2) ?>%
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabel Kriteria -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-check me-2"></i> Daftar Kriteria</span>
            <span class="badge bg-primary rounded-pill"><?= mysqli_num_rows($result) ?> kriteria</span>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th style="width:50px">Kode</th>
                            <th>Nama Kriteria</th>
                            <th class="text-center">Bobot (%)</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Satuan</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-secondary">C<?= $no ?></span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="progress flex-grow-1" style="max-width:80px;height:6px">
                                        <div class="progress-bar" style="width:<?= $row['bobot'] ?>%;background:var(--gradient-main)"></div>
                                    </div>
                                    <span class="fw-bold"><?= number_format($row['bobot'], 0) ?>%</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($row['tipe'] === 'benefit'): ?>
                                <span class="badge badge-benefit badge-custom">
                                    <i class="bi bi-arrow-up-circle me-1"></i> Benefit
                                </span>
                                <?php else: ?>
                                <span class="badge badge-cost badge-custom">
                                    <i class="bi bi-arrow-down-circle me-1"></i> Cost
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-muted small"><?= htmlspecialchars($row['satuan'] ?? '-') ?></td>
                            <td class="text-center small text-muted">
                                <?= $row['tipe']==='benefit' ? 'Semakin besar = semakin baik' : 'Semakin kecil = semakin baik' ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="edit.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Yakin hapus kriteria ini? Semua nilai pada kriteria ini juga terhapus!')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php $no++; endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8faff">
                            <td colspan="2" class="fw-bold px-3 py-2">TOTAL BOBOT</td>
                            <td class="text-center fw-bold <?= $status_bobot ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($total_bobot, 2) ?>%
                            </td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state py-5">
                <i class="bi bi-sliders d-block"></i>
                <h5 class="text-muted">Belum ada kriteria</h5>
                <p class="text-muted small">Tambahkan kriteria penilaian terlebih dahulu</p>
                <a href="create.php" class="btn btn-primary-custom mt-2">
                    <i class="bi bi-plus me-1"></i> Tambah Kriteria Pertama
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Panduan Tipe -->
    <div class="row g-3 mt-3">
        <div class="col-md-6">
            <div class="alert alert-success mb-0 small">
                <i class="bi bi-arrow-up-circle-fill me-2"></i>
                <strong>Benefit</strong>: Nilai yang lebih tinggi lebih disukai.
                Contoh: RAM, Processor Score, Storage.
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-danger mb-0 small">
                <i class="bi bi-arrow-down-circle-fill me-2"></i>
                <strong>Cost</strong>: Nilai yang lebih rendah lebih disukai.
                Contoh: Harga, Berat / Konsumsi Daya.
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="../index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
