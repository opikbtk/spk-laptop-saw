<?php
/**
 * Halaman Edit Laptop
 * Form untuk mengubah data laptop yang sudah ada
 */

session_start();
require_once '../config/database.php';

$page_title = 'Edit Laptop';
$errors = [];

// Ambil ID dari URL
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data laptop berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM laptop WHERE id = $id");
if (mysqli_num_rows($result) === 0) {
    $_SESSION['error'] = 'Data laptop tidak ditemukan!';
    header('Location: index.php');
    exit;
}
$laptop = mysqli_fetch_assoc($result);

// Proses form edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $merek     = trim($_POST['merek'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($nama))  $errors[] = 'Nama laptop wajib diisi!';
    if (empty($merek)) $errors[] = 'Merek laptop wajib diisi!';

    if (empty($errors)) {
        $nama_esc      = mysqli_real_escape_string($conn, $nama);
        $merek_esc     = mysqli_real_escape_string($conn, $merek);
        $deskripsi_esc = mysqli_real_escape_string($conn, $deskripsi);

        $sql = "UPDATE laptop SET nama='$nama_esc', merek='$merek_esc', deskripsi='$deskripsi_esc' WHERE id=$id";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Laptop <strong>$nama</strong> berhasil diperbarui!";
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data: ' . mysqli_error($conn);
        }
    }

    // Update variabel untuk ditampilkan ulang di form
    $laptop['nama']      = $nama;
    $laptop['merek']     = $merek;
    $laptop['deskripsi'] = $deskripsi;
}

include '../includes/header.php';
?>

<div class="container" style="max-width:680px">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-pencil"></i></div>
            <div>
                <h1 class="mb-0">Edit Laptop</h1>
                <p>Ubah data laptop yang sudah tersimpan</p>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger mb-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square me-2"></i> Edit Data Laptop
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label" for="nama">
                        Nama / Model Laptop <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama"
                           value="<?= htmlspecialchars($laptop['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="merek">
                        Merek <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="merek" name="merek" required>
                        <option value="">-- Pilih Merek --</option>
                        <?php
                        $brands = ['Asus','Lenovo','Acer','HP','Dell','Samsung','Microsoft','Apple','Huawei','Xiaomi','MSI','Toshiba','Lainnya'];
                        foreach ($brands as $brand):
                            $sel = ($laptop['merek'] === $brand) ? 'selected' : '';
                        ?>
                        <option value="<?= $brand ?>" <?= $sel ?>><?= $brand ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="deskripsi">Deskripsi (Opsional)</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($laptop['deskripsi'] ?? '') ?></textarea>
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
