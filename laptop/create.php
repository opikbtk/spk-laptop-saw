<?php
/**
 * Halaman Tambah Laptop
 * Form untuk menambahkan data laptop baru ke database
 */

session_start();
require_once '../config/database.php';

$page_title = 'Tambah Laptop';
$errors = [];

// Proses form ketika tombol submit diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan input dari form
    $nama      = trim($_POST['nama'] ?? '');
    $merek     = trim($_POST['merek'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // Validasi input
    if (empty($nama))  $errors[] = 'Nama laptop wajib diisi!';
    if (empty($merek)) $errors[] = 'Merek laptop wajib diisi!';

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $nama_esc      = mysqli_real_escape_string($conn, $nama);
        $merek_esc     = mysqli_real_escape_string($conn, $merek);
        $deskripsi_esc = mysqli_real_escape_string($conn, $deskripsi);

        $sql = "INSERT INTO laptop (nama, merek, deskripsi) VALUES ('$nama_esc', '$merek_esc', '$deskripsi_esc')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Laptop <strong>$nama</strong> berhasil ditambahkan!";
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data: ' . mysqli_error($conn);
        }
    }
}

include '../includes/header.php';
?>

<div class="container" style="max-width:680px">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-plus-circle"></i></div>
            <div>
                <h1 class="mb-0">Tambah Laptop</h1>
                <p>Tambahkan alternatif laptop baru untuk dinilai</p>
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

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-form-check me-2"></i> Form Data Laptop
        </div>
        <div class="card-body p-4">
            <form method="POST" action="">
                <!-- Nama Laptop -->
                <div class="mb-3">
                    <label class="form-label" for="nama">
                        Nama / Model Laptop <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                           placeholder="Contoh: IdeaPad Slim 3, VivoBook 14, Aspire 5"
                           required>
                    <div class="form-text">Isi dengan nama model/seri laptop</div>
                </div>

                <!-- Merek -->
                <div class="mb-3">
                    <label class="form-label" for="merek">
                        Merek <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="merek" name="merek" required>
                        <option value="">-- Pilih Merek --</option>
                        <?php
                        $brands = ['Asus','Lenovo','Acer','HP','Dell','Samsung','Microsoft','Apple','Huawei','Xiaomi','MSI','Toshiba','Lainnya'];
                        foreach ($brands as $brand):
                            $sel = (($_POST['merek'] ?? '') === $brand) ? 'selected' : '';
                        ?>
                        <option value="<?= $brand ?>" <?= $sel ?>><?= $brand ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="form-label" for="deskripsi">Deskripsi (Opsional)</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                              placeholder="Deskripsi singkat tentang laptop ini..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save me-2"></i> Simpan Laptop
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Box -->
    <div class="alert alert-info mt-3 small">
        <i class="bi bi-lightbulb-fill me-2"></i>
        <strong>Tips:</strong> Setelah menambah laptop, jangan lupa mengisi nilai setiap laptop
        terhadap semua kriteria melalui menu <strong>Nilai</strong>.
    </div>
</div>

<?php include '../includes/footer.php'; ?>
