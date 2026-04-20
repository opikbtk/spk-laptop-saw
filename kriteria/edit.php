<?php
/**
 * Halaman Edit Kriteria
 */

session_start();
require_once '../config/database.php';

$page_title = 'Edit Kriteria';
$errors = [];

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$result = mysqli_query($conn, "SELECT * FROM kriteria WHERE id=$id");
if (mysqli_num_rows($result) === 0) {
    $_SESSION['error'] = 'Kriteria tidak ditemukan!';
    header('Location: index.php'); exit;
}
$kriteria = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $bobot  = floatval($_POST['bobot'] ?? 0);
    $tipe   = $_POST['tipe'] ?? '';
    $satuan = trim($_POST['satuan'] ?? '');

    if (empty($nama)) $errors[] = 'Nama kriteria wajib diisi!';
    if ($bobot <= 0 || $bobot > 100) $errors[] = 'Bobot harus antara 1 - 100!';
    if (!in_array($tipe, ['benefit', 'cost'])) $errors[] = 'Tipe harus benefit atau cost!';

    // Cek total bobot (kecualikan bobot kriteria yang sedang diedit)
    $total_tanpa_ini = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(bobot) FROM kriteria WHERE id != $id"))[0] ?? 0;
    if (($total_tanpa_ini + $bobot) > 100.01) {
        $sisa = 100 - $total_tanpa_ini;
        $errors[] = "Total bobot akan melebihi 100%! Sisa: <strong>" . number_format($sisa, 2) . "%</strong>";
    }

    if (empty($errors)) {
        $nama_esc   = mysqli_real_escape_string($conn, $nama);
        $satuan_esc = mysqli_real_escape_string($conn, $satuan);
        $sql = "UPDATE kriteria SET nama='$nama_esc', bobot=$bobot, tipe='$tipe', satuan='$satuan_esc' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Kriteria <strong>$nama</strong> berhasil diperbarui!";
            header('Location: index.php'); exit;
        }
    }
    $kriteria = array_merge($kriteria, ['nama'=>$nama,'bobot'=>$bobot,'tipe'=>$tipe,'satuan'=>$satuan]);
}

include '../includes/header.php';
?>

<div class="container" style="max-width:680px">
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-pencil"></i></div>
            <div><h1 class="mb-0">Edit Kriteria</h1><p>Ubah data kriteria</p></div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header"><i class="bi bi-pencil-square me-2"></i> Edit Kriteria</div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama"
                           value="<?= htmlspecialchars($kriteria['nama']) ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Bobot (%)</label>
                        <input type="number" class="form-control" name="bobot" step="0.01" min="1" max="100"
                               value="<?= $kriteria['bobot'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Satuan</label>
                        <input type="text" class="form-control" name="satuan"
                               value="<?= htmlspecialchars($kriteria['satuan'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Tipe Kriteria</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tipe" id="benefit" value="benefit"
                                   <?= $kriteria['tipe']==='benefit' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-success w-100 py-3" for="benefit">
                                <i class="bi bi-arrow-up-circle-fill d-block fs-4 mb-1"></i>
                                <strong>Benefit</strong>
                                <div class="small opacity-75">Lebih besar = lebih baik</div>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tipe" id="cost" value="cost"
                                   <?= $kriteria['tipe']==='cost' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-danger w-100 py-3" for="cost">
                                <i class="bi bi-arrow-down-circle-fill d-block fs-4 mb-1"></i>
                                <strong>Cost</strong>
                                <div class="small opacity-75">Lebih kecil = lebih baik</div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-semibold">
                        <i class="bi bi-save me-2"></i> Simpan Perubahan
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
