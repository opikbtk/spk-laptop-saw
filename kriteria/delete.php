<?php
/**
 * Script Hapus Kriteria
 */
session_start();
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $res  = mysqli_query($conn, "SELECT nama FROM kriteria WHERE id=$id");
    $row  = mysqli_fetch_assoc($res);
    $nama = $row['nama'] ?? 'Kriteria';

    if (mysqli_query($conn, "DELETE FROM kriteria WHERE id=$id")) {
        $_SESSION['success'] = "Kriteria <strong>$nama</strong> berhasil dihapus!";
    } else {
        $_SESSION['error'] = 'Gagal menghapus: ' . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = 'ID tidak valid!';
}
header('Location: index.php'); exit;
?>
