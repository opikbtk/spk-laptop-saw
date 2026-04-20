<?php
/**
 * Script Hapus Laptop
 * Menghapus data laptop beserta nilai-nilainya (CASCADE)
 */

session_start();
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Ambil nama laptop dulu untuk pesan
    $res  = mysqli_query($conn, "SELECT nama FROM laptop WHERE id = $id");
    $row  = mysqli_fetch_assoc($res);
    $nama = $row['nama'] ?? 'Laptop';

    // Hapus laptop (nilai_alternatif terhapus otomatis karena ON DELETE CASCADE)
    if (mysqli_query($conn, "DELETE FROM laptop WHERE id = $id")) {
        $_SESSION['success'] = "Laptop <strong>$nama</strong> berhasil dihapus!";
    } else {
        $_SESSION['error'] = 'Gagal menghapus: ' . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = 'ID tidak valid!';
}

header('Location: index.php');
exit;
?>
