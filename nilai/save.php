<?php
/**
 * Script Simpan Nilai Alternatif
 * Menggunakan INSERT ... ON DUPLICATE KEY UPDATE
 * sehingga bisa tambah maupun perbarui nilai dalam satu operasi
 */

session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$laptop_id = intval($_POST['laptop_id'] ?? 0);
$nilai_arr = $_POST['nilai'] ?? [];

if ($laptop_id <= 0 || empty($nilai_arr)) {
    $_SESSION['error'] = 'Data tidak valid!';
    header('Location: index.php'); exit;
}

// Cek apakah laptop ada
$res = mysqli_query($conn, "SELECT nama FROM laptop WHERE id=$laptop_id");
if (mysqli_num_rows($res) === 0) {
    $_SESSION['error'] = 'Laptop tidak ditemukan!';
    header('Location: index.php'); exit;
}
$laptop = mysqli_fetch_assoc($res);

$berhasil = 0;
$gagal    = 0;

// Loop setiap nilai dan simpan ke database
foreach ($nilai_arr as $kriteria_id => $nilai) {
    $kriteria_id = intval($kriteria_id);
    $nilai       = floatval($nilai);

    if ($kriteria_id <= 0 || $nilai < 0) { $gagal++; continue; }

    // ON DUPLICATE KEY UPDATE: jika sudah ada, perbarui; jika belum, tambah baru
    $sql = "INSERT INTO nilai_alternatif (laptop_id, kriteria_id, nilai) 
            VALUES ($laptop_id, $kriteria_id, $nilai) 
            ON DUPLICATE KEY UPDATE nilai = $nilai";

    if (mysqli_query($conn, $sql)) {
        $berhasil++;
    } else {
        $gagal++;
    }
}

if ($gagal === 0) {
    $_SESSION['success'] = "Nilai untuk <strong>{$laptop['nama']}</strong> berhasil disimpan ($berhasil kriteria)!";
} else {
    $_SESSION['error'] = "Sebagian nilai gagal disimpan. Berhasil: $berhasil, Gagal: $gagal.";
}

header('Location: index.php');
exit;
?>
