<?php
/**
 * Header Template — SPK Laptop SAW
 * Dark glassmorphism navbar with animated transitions
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));

// Calculate relative base path
$depth = substr_count($_SERVER['PHP_SELF'], '/', 1) - 1;
$base  = str_repeat('../', $depth);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — ' : '' ?>SPK Laptop SAW</title>
    <meta name="description" content="Sistem Pendukung Keputusan Pemilihan Laptop Terbaik untuk Mahasiswa menggunakan Metode SAW">

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts (loaded by CSS @import) -->
    <!-- Custom CSS -->
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base ?>index.php">
            <div class="brand-icon">
                <i class="bi bi-laptop"></i>
            </div>
            <div>
                <span class="brand-title">SPK Laptop</span>
                <span class="brand-sub d-block">METODE SAW</span>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                style="box-shadow:none">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($current_page == 'index.php' && $current_dir == 'spk-laptop') ? 'active' : '' ?>"
                       href="<?= $base ?>index.php">
                        <i class="bi bi-house-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($current_dir == 'laptop') ? 'active' : '' ?>"
                       href="<?= $base ?>laptop/index.php">
                        <i class="bi bi-pc-display me-1"></i> Laptop
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($current_dir == 'kriteria') ? 'active' : '' ?>"
                       href="<?= $base ?>kriteria/index.php">
                        <i class="bi bi-sliders me-1"></i> Kriteria
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($current_dir == 'processor') ? 'active' : '' ?>"
                       href="<?= $base ?>processor/index.php">
                        <i class="bi bi-cpu me-1"></i> Processor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($current_dir == 'nilai') ? 'active' : '' ?>"
                       href="<?= $base ?>nilai/index.php">
                        <i class="bi bi-table me-1"></i> Nilai
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-custom btn-calc <?= ($current_dir == 'perhitungan') ? 'active' : '' ?>"
                       href="<?= $base ?>perhitungan/index.php">
                        <i class="bi bi-calculator-fill me-1"></i> Hitung SAW
                    </a>
                </li>
                <li class="nav-item ms-lg-2 d-flex align-items-center">
                    <button class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" 
                            id="themeToggle" style="width: 32px; height: 32px;" title="Toggle Light/Dark Theme">
                        <i class="bi bi-sun-fill" id="themeIcon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== SCRIPT THEME TOGGLE ===== -->
<script>
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const body = document.body;
    
    // Check local storage for theme
    const currentTheme = localStorage.getItem('theme');
    if (currentTheme === 'light') {
        body.classList.add('light-theme');
        themeIcon.classList.replace('bi-sun-fill', 'bi-moon-fill');
    }

    themeToggle.addEventListener('click', () => {
        body.classList.toggle('light-theme');
        if (body.classList.contains('light-theme')) {
            localStorage.setItem('theme', 'light');
            themeIcon.classList.replace('bi-sun-fill', 'bi-moon-fill');
        } else {
            localStorage.setItem('theme', 'dark');
            themeIcon.classList.replace('bi-moon-fill', 'bi-sun-fill');
        }
    });
</script>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
