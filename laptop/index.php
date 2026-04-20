<?php
/**
 * Halaman Daftar Laptop (Alternatif)
 * Menampilkan semua data laptop yang tersimpan di database
 */

session_start();
require_once '../config/database.php';

$page_title = 'Data Laptop';

// Ambil semua data laptop dari database
$query  = "SELECT l.*, COUNT(na.id) as jumlah_nilai FROM laptop l 
           LEFT JOIN nilai_alternatif na ON l.id = na.laptop_id 
           GROUP BY l.id ORDER BY l.id ASC";
$result = mysqli_query($conn, $query);

include '../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="page-header-icon"><i class="bi bi-pc-display"></i></div>
                <div>
                    <h1 class="mb-0">Data Laptop</h1>
                    <p>Kelola daftar alternatif laptop yang akan dinilai</p>
                </div>
            </div>
            <a href="create.php" class="btn btn-light fw-semibold">
                <i class="bi bi-plus-circle me-2"></i> Tambah Laptop
            </a>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-table me-2"></i> Daftar Alternatif Laptop</span>
            <span class="badge bg-primary rounded-pill"><?= mysqli_num_rows($result) ?> laptop</span>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama Laptop</th>
                            <th>Merek</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Nilai Terisi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        // Hitung total kriteria untuk cek kelengkapan nilai
                        $total_kr = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kriteria"))[0];
                        $lengkap  = ($row['jumlah_nilai'] == $total_kr && $total_kr > 0);
                    ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                    <?= htmlspecialchars($row['merek']) ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
                            <td class="text-center">
                                <?php if ($total_kr > 0): ?>
                                <span class="badge <?= $lengkap ? 'bg-success' : 'bg-warning' ?>">
                                    <?= $row['jumlah_nilai'] ?>/<?= $total_kr ?>
                                    <?= $lengkap ? '✓' : '!' ?>
                                </span>
                                <?php else: ?>
                                <span class="badge bg-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="../nilai/index.php?laptop_id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-outline-info" title="Input Nilai">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="edit.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Yakin hapus laptop ini? Data nilai juga akan terhapus!')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state py-5">
                <i class="bi bi-laptop d-block"></i>
                <h5 class="text-muted">Belum ada data laptop</h5>
                <p class="text-muted small">Klik tombol "Tambah Laptop" untuk menambahkan alternatif</p>
                <a href="create.php" class="btn btn-primary-custom mt-2">
                    <i class="bi bi-plus me-1"></i> Tambah Laptop Pertama
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-3">
        <a href="../index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
