<?php
/**
 * Konfigurasi Koneksi Database
 * SPK Pemilihan Laptop - Metode SAW
 * 
 * Ubah sesuai konfigurasi server lokal Anda
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Username database Anda
define('DB_PASS', '');           // Password database Anda
define('DB_NAME', 'spk_laptop'); // Nama database

// Membuat koneksi ke MySQL menggunakan mysqli
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek apakah koneksi berhasil
if (!$conn) {
    die('<div style="font-family:sans-serif;padding:20px;background:#fee2e2;border:1px solid #ef4444;border-radius:8px;margin:20px;">
        <h3 style="color:#dc2626">❌ Koneksi Database Gagal!</h3>
        <p>Error: ' . mysqli_connect_error() . '</p>
        <p>Pastikan:</p>
        <ul>
            <li>XAMPP/MySQL sudah dijalankan</li>
            <li>Database <strong>spk_laptop</strong> sudah dibuat</li>
            <li>Username dan password sudah benar</li>
        </ul>
    </div>');
}

// Set charset ke utf8mb4 agar mendukung karakter khusus
mysqli_set_charset($conn, 'utf8mb4');
?>
