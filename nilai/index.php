<?php
/**
 * Halaman Input Nilai Alternatif
 * Memasukkan nilai setiap laptop terhadap setiap kriteria
 * Bisa diisi per-laptop atau semua sekaligus
 */

session_start();
require_once '../config/database.php';

$page_title = 'Input Nilai';

// Ambil semua laptop dan kriteria
$laptops  = mysqli_query($conn, "SELECT * FROM laptop ORDER BY id ASC");
$kriterias = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");

// Ambil filter laptop_id dari URL (opsional)
$filter_laptop_id = intval($_GET['laptop_id'] ?? 0);

// Konversi ke array untuk kemudahan
$list_laptop   = [];
$list_kriteria = [];
while ($row = mysqli_fetch_assoc($laptops))  $list_laptop[] = $row;
while ($row = mysqli_fetch_assoc($kriterias)) $list_kriteria[] = $row;

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-table"></i></div>
            <div>
                <h1 class="mb-0">Input Nilai Alternatif</h1>
                <p>Masukkan nilai setiap laptop pada setiap kriteria</p>
            </div>
        </div>
    </div>

    <?php if (empty($list_laptop)): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Belum ada data laptop. <a href="../laptop/create.php">Tambah laptop terlebih dahulu</a>.
    </div>
    <?php elseif (empty($list_kriteria)): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Belum ada kriteria. <a href="../kriteria/create.php">Tambah kriteria terlebih dahulu</a>.
    </div>
    <?php else: ?>

    <!-- Pilih Laptop -->
    <?php if ($filter_laptop_id > 0): ?>
        <?php
        // Cari laptop yang dipilih
        $laptop_aktif = null;
        foreach ($list_laptop as $l) {
            if ($l['id'] == $filter_laptop_id) { $laptop_aktif = $l; break; }
        }
        ?>
        <?php if ($laptop_aktif): ?>
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-laptop me-2"></i> Input Nilai: 
                        <strong><?= htmlspecialchars($laptop_aktif['nama']) ?></strong></span>
                    <a href="index.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-grid me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <?php include 'form_nilai.php'; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Tampilkan semua laptop dalam accordion -->
        <?php foreach ($list_laptop as $idx => $lp): ?>
            <?php
            // Hitung nilai yang sudah diisi
            $jml_nilai = mysqli_fetch_row(mysqli_query($conn, 
                "SELECT COUNT(*) FROM nilai_alternatif WHERE laptop_id={$lp['id']}"))[0];
            $lengkap   = ($jml_nilai == count($list_kriteria));
            ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center"
                     style="cursor:pointer" onclick="togglePanel(<?= $lp['id'] ?>)">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-secondary">A<?= $idx+1 ?></span>
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars($lp['nama']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($lp['merek']) ?></small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge <?= $lengkap ? 'bg-success' : 'bg-warning' ?>">
                            <?= $jml_nilai ?>/<?= count($list_kriteria) ?> 
                            <?= $lengkap ? '✓ Lengkap' : 'Belum Lengkap' ?>
                        </span>
                        <i class="bi bi-chevron-down" id="chevron-<?= $lp['id'] ?>"></i>
                    </div>
                </div>
                <div id="panel-<?= $lp['id'] ?>" style="display:<?= $lengkap ? 'none' : 'block' ?>">
                    <div class="card-body">
                        <?php
                        $filter_laptop_id = $lp['id'];
                        $laptop_aktif = $lp;
                        include 'form_nilai.php';
                        ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php endif; ?>

    <a href="../index.php" class="btn btn-outline-secondary mt-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

<script>
function togglePanel(id) {
    const panel   = document.getElementById('panel-' + id);
    const chevron = document.getElementById('chevron-' + id);
    if (panel.style.display === 'none') {
        panel.style.display = 'block';
        chevron.className = 'bi bi-chevron-up';
    } else {
        panel.style.display = 'none';
        chevron.className = 'bi bi-chevron-down';
    }
}
</script>

<?php include '../includes/footer.php'; ?>
