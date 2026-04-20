<?php
/**
 * Dashboard — SPK Pemilihan Laptop (Metode SAW)
 */

session_start();
require_once 'config/database.php';

$page_title = 'Dashboard';

// Statistik
$total_laptop   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM laptop"))[0];
$total_kriteria = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kriteria"))[0];
$total_nilai    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM nilai_alternatif"))[0];
$total_bobot    = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(bobot) FROM kriteria"))[0] ?? 0;

$bisa_hitung = ($total_laptop > 0 && $total_kriteria > 0 &&
                $total_nilai == ($total_laptop * $total_kriteria));

include 'includes/header.php';
?>

<div class="container">

    <!-- ===== HERO ===== -->
    <div class="hero-section mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8" style="position:relative;z-index:2">
                <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill"
                     style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);font-size:.78rem">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Tugas Kuliah — Semester 6</span>
                </div>
                <h1>Sistem Pendukung Keputusan</h1>
                <p class="mb-4">Temukan laptop terbaik untuk mahasiswa dengan metode
                    <strong>SAW (Simple Additive Weighting)</strong>.
                    Bandingkan hingga <?= $total_laptop ?> laptop dari <?= $total_kriteria ?> kriteria penilaian.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($bisa_hitung): ?>
                    <a href="perhitungan/index.php" class="btn px-4 py-2 fw-bold"
                       style="background:rgba(255,255,255,0.15);backdrop-filter:blur(10px);color:#fff;border:1px solid rgba(255,255,255,0.2);border-radius:12px">
                        <i class="bi bi-calculator-fill me-2"></i> Hitung SAW
                    </a>
                    <?php endif; ?>
                    <a href="laptop/index.php" class="btn btn-outline-light px-4 py-2"
                       style="border-radius:12px">
                        <i class="bi bi-plus-circle me-2"></i> Kelola Data
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-end d-none d-lg-block" style="position:relative;z-index:1">
                <i class="bi bi-laptop hero-laptop-icon"></i>
            </div>
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="row g-3 mb-4">
        <?php
        $stats = [
            ['num'=>$total_laptop,  'label'=>'Alternatif Laptop', 'icon'=>'bi-laptop',    'cls'=>'stat-card-1'],
            ['num'=>$total_kriteria,'label'=>'Kriteria Penilaian','icon'=>'bi-sliders',   'cls'=>'stat-card-2'],
            ['num'=>number_format($total_bobot,0).'<small style="font-size:.9rem">%</small>', 'label'=>'Total Bobot Kriteria', 'icon'=>'bi-pie-chart', 'cls'=>'stat-card-3'],
            ['num'=>$total_nilai,   'label'=>'Data Nilai Tersimpan','icon'=>'bi-table',    'cls'=>'stat-card-4'],
        ];
        foreach ($stats as $s): ?>
        <div class="col-6 col-xl-3">
            <div class="stat-card <?= $s['cls'] ?>">
                <div class="stat-number"><?= $s['num'] ?></div>
                <div class="stat-label"><?= $s['label'] ?></div>
                <i class="bi <?= $s['icon'] ?> stat-icon"></i>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- ===== ALUR PENGGUNAAN ===== -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-signpost-split me-2" style="color:var(--primary)"></i> Alur Penggunaan
                </div>
                <div class="card-body p-3">
                    <?php
                    $steps = [
                        ['i'=>'bi-sliders',    'n'=>1, 't'=>'Atur Kriteria',     'd'=>'Tentukan kriteria, bobot, dan tipe benefit/cost.',       'l'=>'kriteria/index.php', 'c'=>'#6366f1'],
                        ['i'=>'bi-pc-display', 'n'=>2, 't'=>'Input Data Laptop', 'd'=>'Tambahkan alternatif laptop yang akan dibandingkan.',    'l'=>'laptop/index.php',   'c'=>'#0891b2'],
                        ['i'=>'bi-table',      'n'=>3, 't'=>'Isi Nilai',         'd'=>'Masukkan nilai setiap laptop pada setiap kriteria.',     'l'=>'nilai/index.php',    'c'=>'#059669'],
                        ['i'=>'bi-calculator', 'n'=>4, 't'=>'Hitung & Ranking',  'd'=>'Sistem menghitung normalisasi, preferensi, dan ranking.','l'=>'perhitungan/index.php','c'=>'#d97706'],
                    ];
                    foreach ($steps as $idx => $s): ?>
                    <a href="<?= $s['l'] ?>" class="text-decoration-none d-block mb-2">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                             style="border:1px solid var(--border);transition:all .25s;position:relative;overflow:hidden"
                             onmouseover="this.style.borderColor='<?= $s['c'] ?>40';this.style.background='<?= $s['c'] ?>08'"
                             onmouseout="this.style.borderColor='';this.style.background=''">
                            <div style="width:42px;height:42px;background:<?= $s['c'] ?>;border-radius:12px;
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                        box-shadow:0 4px 14px <?= $s['c'] ?>40">
                                <i class="bi <?= $s['i'] ?> text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold" style="color:var(--text);font-size:.9rem">
                                    <span class="badge me-1" style="background:<?= $s['c'] ?>;font-size:.55rem;vertical-align:middle">
                                        <?= $s['n'] ?>
                                    </span>
                                    <?= $s['t'] ?>
                                </div>
                                <div style="color:var(--text-muted);font-size:.8rem"><?= $s['d'] ?></div>
                            </div>
                            <i class="bi bi-chevron-right" style="color:var(--text-muted);font-size:.8rem"></i>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5 d-flex flex-column gap-4">
            <!-- ===== STATUS ===== -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-activity me-2" style="color:var(--primary)"></i> Status Sistem
                </div>
                <div class="card-body p-3">
                    <?php
                    $checks = [
                        ['l'=>'Data Laptop',   'ok'=> $total_laptop > 0,    'v'=> $total_laptop.' laptop'],
                        ['l'=>'Data Kriteria', 'ok'=> $total_kriteria > 0,  'v'=> $total_kriteria.' kriteria'],
                        ['l'=>'Total Bobot',   'ok'=> abs($total_bobot - 100) < 0.01, 'v'=> $total_bobot.'%'],
                        ['l'=>'Data Nilai',    'ok'=> $total_laptop > 0 && $total_kriteria > 0 && $total_nilai == ($total_laptop * $total_kriteria),
                                               'v'=> $total_nilai.' / '.($total_laptop*$total_kriteria).' nilai'],
                        ['l'=>'Siap Hitung',   'ok'=> $bisa_hitung, 'v'=> $bisa_hitung ? 'Ya ✓' : 'Belum'],
                    ];
                    foreach ($checks as $c): ?>
                    <div class="d-flex justify-content-between align-items-center py-2"
                         style="border-bottom:1px solid var(--border)">
                        <span class="small" style="color:var(--text-secondary)"><?= $c['l'] ?></span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small" style="color:var(--text-muted)"><?= $c['v'] ?></span>
                            <?php if ($c['ok']): ?>
                            <i class="bi bi-check-circle-fill" style="color:var(--success)"></i>
                            <?php else: ?>
                            <i class="bi bi-x-circle-fill" style="color:var(--danger)"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="mt-3">
                        <?php if ($bisa_hitung): ?>
                        <a href="perhitungan/index.php" class="btn btn-primary-custom w-100">
                            <i class="bi bi-play-fill me-1"></i> Jalankan Perhitungan SAW
                        </a>
                        <?php else: ?>
                        <div class="alert alert-warning small mb-0 py-2 px-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Lengkapi semua data terlebih dahulu.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ===== KONSEP SAW ===== -->
            <div class="card flex-grow-1">
                <div class="card-header">
                    <i class="bi bi-lightbulb me-2" style="color:var(--warning)"></i> Konsep Metode SAW
                </div>
                <div class="card-body p-3 small">
                    <p class="fw-semibold mb-1" style="color:var(--text)">
                        📌 Simple Additive Weighting
                    </p>
                    <p style="color:var(--text-muted)" class="mb-3">
                        Setiap nilai dinormalisasi ke skala 0–1 lalu dikalikan bobot kriteria.
                    </p>
                    <div class="p-2 rounded-2 mb-2 text-center"
                         style="background:rgba(52,211,153,0.06);border:1px solid rgba(52,211,153,0.15);font-family:'JetBrains Mono',monospace;font-size:.75rem">
                        <span style="color:var(--success)">Benefit</span>
                        <span style="color:var(--text-muted)">→</span>
                        r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)
                    </div>
                    <div class="p-2 rounded-2 mb-2 text-center"
                         style="background:rgba(248,113,113,0.06);border:1px solid rgba(248,113,113,0.15);font-family:'JetBrains Mono',monospace;font-size:.75rem">
                        <span style="color:var(--danger)">Cost</span>
                        <span style="color:var(--text-muted)">→</span>
                        r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub>
                    </div>
                    <div class="p-2 rounded-2 text-center"
                         style="background:rgba(99,102,241,0.06);border:1px solid rgba(99,102,241,0.15);font-family:'JetBrains Mono',monospace;font-size:.75rem">
                        <span style="color:var(--primary)">Preferensi</span>
                        <span style="color:var(--text-muted)">→</span>
                        V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
