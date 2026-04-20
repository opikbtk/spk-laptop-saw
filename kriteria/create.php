<?php
/**
 * Halaman Tambah Kriteria
 */

session_start();
require_once '../config/database.php';

$page_title = 'Tambah Kriteria';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $bobot  = floatval($_POST['bobot'] ?? 0);
    $tipe   = $_POST['tipe'] ?? '';
    $satuan = trim($_POST['satuan'] ?? '');

    if (empty($nama)) $errors[] = 'Nama kriteria wajib diisi!';
    if ($bobot <= 0 || $bobot > 100) $errors[] = 'Bobot harus antara 1 - 100!';
    if (!in_array($tipe, ['benefit', 'cost'])) $errors[] = 'Tipe harus benefit atau cost!';

    // Cek apakah total bobot melebihi 100
    $current_total = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(bobot) FROM kriteria"))[0] ?? 0;
    if (($current_total + $bobot) > 100.01) {
        $sisa = 100 - $current_total;
        $errors[] = "Total bobot akan melebihi 100%! Sisa bobot yang tersedia: <strong>" . number_format($sisa, 2) . "%</strong>";
    }

    if (empty($errors)) {
        $nama_esc   = mysqli_real_escape_string($conn, $nama);
        $satuan_esc = mysqli_real_escape_string($conn, $satuan);

        $sql = "INSERT INTO kriteria (nama, bobot, tipe, satuan) VALUES ('$nama_esc', $bobot, '$tipe', '$satuan_esc')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Kriteria <strong>$nama</strong> berhasil ditambahkan!";
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . mysqli_error($conn);
        }
    }
}

// Ambil total bobot saat ini
$current_total = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(bobot) FROM kriteria"))[0] ?? 0;
$sisa_bobot    = 100 - $current_total;

include '../includes/header.php';
?>

<div class="container" style="max-width:680px">
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-plus-circle"></i></div>
            <div>
                <h1 class="mb-0">Tambah Kriteria</h1>
                <p>Tambahkan kriteria penilaian baru</p>
            </div>
        </div>
    </div>

    <!-- Info Sisa Bobot -->
    <div class="alert alert-info mb-3 small">
        <i class="bi bi-info-circle-fill me-2"></i>
        Total bobot saat ini: <strong><?= number_format($current_total, 2) ?>%</strong>.
        Sisa yang bisa diisi: <strong><?= number_format($sisa_bobot, 2) ?>%</strong>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><i class="bi bi-sliders me-2"></i> Form Kriteria</div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                           placeholder="Contoh: Harga, RAM, Processor, Storage, Berat" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Bobot (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="bobot" step="0.01" min="1" max="100"
                               value="<?= $_POST['bobot'] ?? '' ?>"
                               placeholder="Contoh: 25" required>
                        <div class="form-text">Total semua bobot harus = 100%</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Satuan</label>
                        <input type="text" class="form-control" name="satuan"
                               value="<?= htmlspecialchars($_POST['satuan'] ?? '') ?>"
                               placeholder="Contoh: Juta Rp, GB, Score, Kg">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Tipe Kriteria <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tipe" id="benefit" value="benefit"
                                   <?= (($_POST['tipe'] ?? '') === 'benefit') ? 'checked' : '' ?> required>
                            <label class="btn btn-outline-success w-100 py-3" for="benefit">
                                <i class="bi bi-arrow-up-circle-fill d-block fs-4 mb-1"></i>
                                <strong>Benefit</strong>
                                <div class="small opacity-75">Lebih besar = lebih baik</div>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tipe" id="cost" value="cost"
                                   <?= (($_POST['tipe'] ?? '') === 'cost') ? 'checked' : '' ?>>
                            <label class="btn btn-outline-danger w-100 py-3" for="cost">
                                <i class="bi bi-arrow-down-circle-fill d-block fs-4 mb-1"></i>
                                <strong>Cost</strong>
                                <div class="small opacity-75">Lebih kecil = lebih baik</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save me-2"></i> Simpan Kriteria
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
