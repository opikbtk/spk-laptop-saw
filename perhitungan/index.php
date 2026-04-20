<?php
/**
 * ============================================================
 * HALAMAN PERHITUNGAN SAW (Simple Additive Weighting)
 * ============================================================
 * FLOW:
 * 1. User memilih laptop mana saja yang ingin dibandingkan (checkbox)
 * 2. Klik "Hitung SAW" → sistem menghitung hanya untuk laptop terpilih
 * 3. Tampilkan hasil normalisasi, preferensi, dan ranking
 * ============================================================
 */

session_start();
require_once '../config/database.php';

$page_title = 'Perhitungan SAW';

// ============================================================
// AMBIL DATA AWAL
// ============================================================
$res_kr    = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
$kriterias = [];
while ($row = mysqli_fetch_assoc($res_kr)) {
    $row['bobot_desimal'] = $row['bobot'] / 100;
    $kriterias[] = $row;
}

$res_lp  = mysqli_query($conn, "SELECT l.*, COUNT(na.id) as jml_nilai FROM laptop l LEFT JOIN nilai_alternatif na ON l.id = na.laptop_id GROUP BY l.id ORDER BY l.id ASC");
$all_laptops = [];
while ($row = mysqli_fetch_assoc($res_lp)) $all_laptops[] = $row;

$total_kr = count($kriterias);
$total_lp = count($all_laptops);

// ============================================================
// CEK: Apakah user sudah submit pilihan laptop? (POST)
// ============================================================
$selected_ids = [];
$is_calculating = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['laptop_ids'])) {
    $selected_ids = array_map('intval', $_POST['laptop_ids']);
    // Minimal 2 laptop
    if (count($selected_ids) >= 2) {
        $is_calculating = true;
    }
}

// ============================================================
// PROSES SAW (hanya jika ada pilihan)
// ============================================================
$can_calc  = false;
$error_msg = '';
$laptops   = []; // Laptop yang dipilih saja
$matriks   = [];
$hasil_normalisasi = [];
$hasil_preferensi  = [];
$max_per_kriteria  = [];
$min_per_kriteria  = [];
$ranking   = [];

if ($is_calculating) {
    // Filter laptop yang dipilih
    foreach ($all_laptops as $lp) {
        if (in_array($lp['id'], $selected_ids)) {
            $laptops[] = $lp;
        }
    }

    if ($total_kr === 0) {
        $error_msg = 'Belum ada kriteria. Silakan tambahkan kriteria terlebih dahulu.';
    } elseif (empty($laptops)) {
        $error_msg = 'Laptop yang dipilih tidak ditemukan.';
    } else {
        // Ambil nilai alternatif hanya untuk laptop terpilih
        $ids_str = implode(',', $selected_ids);
        $res_nilai = mysqli_query($conn, 
            "SELECT laptop_id, kriteria_id, nilai FROM nilai_alternatif 
             WHERE laptop_id IN ($ids_str) ORDER BY laptop_id, kriteria_id");
        while ($row = mysqli_fetch_assoc($res_nilai)) {
            $matriks[$row['laptop_id']][$row['kriteria_id']] = floatval($row['nilai']);
        }

        // Cek kelengkapan nilai
        $nilai_kurang = [];
        foreach ($laptops as $lp) {
            foreach ($kriterias as $kr) {
                if (!isset($matriks[$lp['id']][$kr['id']])) {
                    $nilai_kurang[] = "<strong>{$lp['nama']}</strong> - {$kr['nama']}";
                }
            }
        }

        if (!empty($nilai_kurang)) {
            $error_msg = 'Data nilai belum lengkap! Silakan isi nilai yang masih kosong:<br>'
                       . '<ul class="mb-0 mt-1">'
                       . implode('', array_map(fn($x) => "<li>$x</li>", array_slice($nilai_kurang, 0, 5)))
                       . (count($nilai_kurang) > 5 ? '<li>... dan ' . (count($nilai_kurang)-5) . ' lainnya</li>' : '')
                       . '</ul>';
        } else {
            $can_calc = true;
        }
    }

    // --- HITUNG SAW ---
    if ($can_calc) {
        // Max & Min per kriteria (hanya dari laptop terpilih!)
        foreach ($kriterias as $kr) {
            $kid    = $kr['id'];
            $values = [];
            foreach ($laptops as $lp) {
                $values[] = $matriks[$lp['id']][$kid];
            }
            $max_per_kriteria[$kid] = max($values);
            $min_per_kriteria[$kid] = min($values);
        }

        // Normalisasi
        foreach ($laptops as $lp) {
            $lid = $lp['id'];
            foreach ($kriterias as $kr) {
                $kid   = $kr['id'];
                $x_ij  = $matriks[$lid][$kid];
                $max_j = $max_per_kriteria[$kid];
                $min_j = $min_per_kriteria[$kid];

                if ($kr['tipe'] === 'benefit') {
                    $r_ij = ($max_j != 0) ? $x_ij / $max_j : 0;
                } else {
                    $r_ij = ($x_ij != 0) ? $min_j / $x_ij : 0;
                }
                $hasil_normalisasi[$lid][$kid] = $r_ij;
            }
        }

        // Nilai Preferensi
        foreach ($laptops as $lp) {
            $lid = $lp['id'];
            $Vi  = 0;
            foreach ($kriterias as $kr) {
                $kid  = $kr['id'];
                $w_j  = $kr['bobot_desimal'];
                $r_ij = $hasil_normalisasi[$lid][$kid];
                $Vi  += $w_j * $r_ij;
            }
            $hasil_preferensi[$lid] = $Vi;
        }

        // Ranking
        arsort($hasil_preferensi);
        $rank = 1;
        foreach ($hasil_preferensi as $lid => $Vi) {
            $laptop_data = null;
            foreach ($laptops as $lp) {
                if ($lp['id'] == $lid) { $laptop_data = $lp; break; }
            }
            $ranking[] = [
                'rank'   => $rank++,
                'laptop' => $laptop_data,
                'Vi'     => $Vi,
            ];
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-calculator"></i></div>
            <div>
                <h1 class="mb-0">Perhitungan SAW</h1>
                <p>Simple Additive Weighting — Pilih laptop, bandingkan, dapatkan rekomendasi</p>
            </div>
        </div>
    </div>

    <?php if (!$is_calculating): ?>
    <!-- =======================================================
         STEP 0: PILIH LAPTOP YANG AKAN DIBANDINGKAN
         ======================================================= -->
    
    <?php if ($total_kr === 0 || $total_lp === 0): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php if ($total_kr === 0): ?>
            Belum ada kriteria. <a href="../kriteria/create.php">Tambah kriteria</a> terlebih dahulu.
        <?php else: ?>
            Belum ada data laptop. <a href="../laptop/create.php">Tambah laptop</a> terlebih dahulu.
        <?php endif; ?>
    </div>
    <?php else: ?>

    <div class="step-card mb-4">
        <div class="step-header">
            <div class="step-number"><i class="bi bi-check2-square" style="font-size:.75rem"></i></div>
            <div class="flex-grow-1">
                <h5 class="mb-0">Pilih Laptop yang Akan Dibandingkan</h5>
                <small>Centang minimal 2 laptop, lalu klik "Hitung SAW"</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary rounded-pill px-3 py-2" id="counterBadge" style="font-size:.8rem">
                    0 dipilih
                </span>
            </div>
        </div>
        <div class="p-3">
            <!-- Search & Controls -->
            <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
                <div class="flex-grow-1" style="max-width:350px">
                    <div class="input-group">
                        <span class="input-group-text" style="border-right:none"><i class="bi bi-search" style="font-size:.8rem"></i></span>
                        <input type="text" class="form-control" id="searchLaptop" 
                               placeholder="Cari nama laptop atau merek..." 
                               style="border-left:none"
                               oninput="filterLaptops()">
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                    <i class="bi bi-check-all me-1"></i> Pilih Semua
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                    <i class="bi bi-x-circle me-1"></i> Batal Semua
                </button>
            </div>

            <!-- Laptop Selection Form -->
            <form method="POST" id="sawForm">
                <div class="row g-2" id="laptopGrid">
                    <?php foreach ($all_laptops as $idx => $lp):
                        $lengkap = ($lp['jml_nilai'] == $total_kr && $total_kr > 0);
                    ?>
                    <div class="col-md-6 col-lg-4 laptop-item" 
                         data-nama="<?= strtolower($lp['nama']) ?>" 
                         data-merek="<?= strtolower($lp['merek']) ?>">
                        <label class="d-block" style="cursor:pointer" for="lp_<?= $lp['id'] ?>">
                            <div class="laptop-select-card p-3 rounded-3" id="card_<?= $lp['id'] ?>">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="checkbox" class="form-check-input laptop-checkbox" 
                                           name="laptop_ids[]" value="<?= $lp['id'] ?>" 
                                           id="lp_<?= $lp['id'] ?>"
                                           <?= !$lengkap ? 'disabled' : '' ?>
                                           onchange="updateCounter(); toggleCardStyle(this, <?= $lp['id'] ?>)"
                                           style="width:20px;height:20px;flex-shrink:0">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary" style="font-size:.55rem">A<?= $idx+1 ?></span>
                                            <span class="fw-semibold text-truncate" style="font-size:.85rem"><?= htmlspecialchars($lp['nama']) ?></span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <span class="badge bg-primary" style="font-size:.6rem"><?= $lp['merek'] ?></span>
                                            <?php if ($lengkap): ?>
                                            <span class="badge bg-success" style="font-size:.55rem">
                                                <i class="bi bi-check-circle-fill me-1"></i>Lengkap
                                            </span>
                                            <?php else: ?>
                                            <span class="badge bg-danger" style="font-size:.55rem">
                                                <i class="bi bi-x-circle-fill me-1"></i>Nilai belum lengkap
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Submit Button -->
                <div class="mt-4 pt-3" style="border-top:1px solid var(--border)">
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <div class="small" style="color:var(--text-muted)">
                            <i class="bi bi-info-circle me-1"></i>
                            Hanya laptop dengan data nilai <strong>lengkap</strong> yang bisa dipilih.
                        </div>
                        <button type="submit" class="btn btn-primary-custom px-4 py-2" id="btnHitung" disabled>
                            <i class="bi bi-calculator-fill me-2"></i> 
                            Hitung SAW <span id="btnCount">(0 laptop)</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php endif; ?>

    <?php else: ?>
    <!-- =======================================================
         HASIL PERHITUNGAN SAW
         ======================================================= -->
    
    <!-- Info: Laptop yang dibandingkan -->
    <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
        <span class="small fw-semibold" style="color:var(--text-secondary)">
            <i class="bi bi-laptop me-1"></i> Membandingkan <?= count($laptops) ?> laptop:
        </span>
        <?php foreach ($laptops as $lp): ?>
        <span class="badge bg-primary" style="font-size:.7rem"><?= htmlspecialchars($lp['nama']) ?></span>
        <?php endforeach; ?>
        <form method="GET" class="ms-auto">
            <a href="index.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Pilih Ulang
            </a>
        </form>
    </div>

    <?php if (!$can_calc): ?>
    <!-- Error State -->
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Tidak bisa menghitung!</strong><br>
        <?= $error_msg ?>
    </div>
    <a href="../nilai/index.php" class="btn btn-primary-custom">
        <i class="bi bi-pencil me-2"></i> Lengkapi Data Nilai
    </a>
    <?php else: ?>

    <!-- ===================================================
         STEP 1: MATRIKS KEPUTUSAN AWAL
         =================================================== -->
    <div class="step-card mb-4">
        <div class="step-header">
            <div class="step-number">1</div>
            <div>
                <h5 class="mb-0">Matriks Keputusan</h5>
                <small>Nilai asli setiap alternatif terhadap setiap kriteria</small>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php foreach ($kriterias as $idx => $kr): ?>
                            <th class="text-center">
                                C<?= $idx+1 ?><br>
                                <small style="font-weight:400;opacity:.8"><?= htmlspecialchars($kr['nama']) ?></small><br>
                                <span class="badge <?= $kr['tipe']==='benefit' ? 'bg-success' : 'bg-danger' ?>" 
                                      style="font-size:.6rem"><?= $kr['tipe'] ?></span>
                            </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laptops as $idx2 => $lp): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary me-1">A<?= $idx2+1 ?></span>
                                <strong><?= htmlspecialchars($lp['nama']) ?></strong>
                                <small class="text-muted d-block ms-4"><?= $lp['merek'] ?></small>
                            </td>
                            <?php foreach ($kriterias as $kr): ?>
                            <td class="text-center">
                                <?= number_format($matriks[$lp['id']][$kr['id']], 2) ?>
                                <small class="text-muted d-block"><?= $kr['satuan'] ?></small>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:rgba(99,102,241,0.04)">
                            <td class="fw-bold small">Max / Min (untuk normalisasi)</td>
                            <?php foreach ($kriterias as $kr): ?>
                            <td class="text-center small">
                                <?php if ($kr['tipe'] === 'benefit'): ?>
                                <span class="text-success fw-bold">Max = <?= number_format($max_per_kriteria[$kr['id']],2) ?></span>
                                <?php else: ?>
                                <span class="text-danger fw-bold">Min = <?= number_format($min_per_kriteria[$kr['id']],2) ?></span>
                                <?php endif; ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- ===================================================
         STEP 2: NORMALISASI MATRIKS
         =================================================== -->
    <div class="step-card mb-4">
        <div class="step-header">
            <div class="step-number">2</div>
            <div>
                <h5 class="mb-0">Normalisasi Matriks (r<sub>ij</sub>)</h5>
                <small>Benefit: r = x / max(x) &nbsp;|&nbsp; Cost: r = min(x) / x</small>
            </div>
        </div>
        <div class="p-3">
            <!-- Rumus Box -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 text-center" style="background:rgba(52,211,153,0.06);border:1px solid rgba(52,211,153,0.15)">
                        <div class="fw-bold text-success mb-1"><i class="bi bi-arrow-up-circle me-1"></i> BENEFIT</div>
                        <div style="font-family:'JetBrains Mono',monospace;font-size:1.05rem">
                            r<sub>ij</sub> = x<sub>ij</sub> / <span class="text-success fw-bold">max(x<sub>j</sub>)</span>
                        </div>
                        <small class="text-muted">Dibagi nilai terbesar pada kolom</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 text-center" style="background:rgba(248,113,113,0.06);border:1px solid rgba(248,113,113,0.15)">
                        <div class="fw-bold text-danger mb-1"><i class="bi bi-arrow-down-circle me-1"></i> COST</div>
                        <div style="font-family:'JetBrains Mono',monospace;font-size:1.05rem">
                            r<sub>ij</sub> = <span class="text-danger fw-bold">min(x<sub>j</sub>)</span> / x<sub>ij</sub>
                        </div>
                        <small class="text-muted">Nilai terkecil dibagi nilai pada baris</small>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php foreach ($kriterias as $idx => $kr): ?>
                            <th class="text-center">
                                C<?= $idx+1 ?>
                                <small class="d-block" style="font-weight:400;opacity:.8"><?= htmlspecialchars($kr['nama']) ?></small>
                                <small style="font-size:.6rem">(<?= $kr['tipe'] ?>)</small>
                            </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laptops as $idx2 => $lp): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary me-1">A<?= $idx2+1 ?></span>
                                <strong><?= htmlspecialchars($lp['nama']) ?></strong>
                            </td>
                            <?php foreach ($kriterias as $kr): ?>
                            <?php 
                                $r = $hasil_normalisasi[$lp['id']][$kr['id']];
                                $x = $matriks[$lp['id']][$kr['id']];
                                if ($kr['tipe'] === 'benefit') {
                                    $rumus = number_format($x,2) . ' / ' . number_format($max_per_kriteria[$kr['id']],2);
                                } else {
                                    $rumus = number_format($min_per_kriteria[$kr['id']],2) . ' / ' . number_format($x,2);
                                }
                            ?>
                            <td class="text-center cell-normalized">
                                <span title="<?= $rumus ?> = <?= number_format($r,4) ?>">
                                    <?= number_format($r, 4) ?>
                                </span>
                                <small class="text-muted d-block" style="font-size:.65rem"><?= $rumus ?></small>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===================================================
         STEP 3: NILAI PREFERENSI (Vi)
         =================================================== -->
    <div class="step-card mb-4">
        <div class="step-header">
            <div class="step-number">3</div>
            <div>
                <h5 class="mb-0">Nilai Preferensi (V<sub>i</sub>)</h5>
                <small>V<sub>i</sub> = &sum; (w<sub>j</sub> &times; r<sub>ij</sub>)</small>
            </div>
        </div>
        <div class="p-3">
            <!-- Bobot Info -->
            <div class="mb-3 p-3 rounded-3" style="background:rgba(99,102,241,0.05);border:1px solid var(--border)">
                <div class="fw-semibold mb-2 small" style="color:var(--text-secondary)"><i class="bi bi-info-circle me-1"></i> Bobot Kriteria:</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($kriterias as $idx => $kr): ?>
                    <span class="badge px-3 py-2" style="background:rgba(99,102,241,0.1);color:var(--primary)">
                        C<?= $idx+1 ?> (<?= htmlspecialchars($kr['nama']) ?>) = 
                        <strong><?= number_format($kr['bobot_desimal'], 2) ?></strong>
                        <small style="opacity:.75">(<?= $kr['bobot'] ?>%)</small>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php foreach ($kriterias as $idx => $kr): ?>
                            <th class="text-center">
                                w<?= $idx+1 ?>&times;r<br>
                                <small style="font-weight:400;opacity:.8">C<?= $idx+1 ?> (<?= $kr['bobot'] ?>%)</small>
                            </th>
                            <?php endforeach; ?>
                            <th class="text-center">V<sub>i</sub></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laptops as $idx2 => $lp): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary me-1">A<?= $idx2+1 ?></span>
                                <strong><?= htmlspecialchars($lp['nama']) ?></strong>
                            </td>
                            <?php
                            $Vi_row = 0;
                            foreach ($kriterias as $kr):
                                $r  = $hasil_normalisasi[$lp['id']][$kr['id']];
                                $w  = $kr['bobot_desimal'];
                                $wr = $w * $r;
                                $Vi_row += $wr;
                            ?>
                            <td class="text-center cell-weighted">
                                <?= number_format($wr, 4) ?>
                                <small class="text-muted d-block" style="font-size:.65rem">
                                    <?= number_format($w,2) ?>&times;<?= number_format($r,4) ?>
                                </small>
                            </td>
                            <?php endforeach; ?>
                            <td class="text-center cell-score">
                                <?= number_format($hasil_preferensi[$lp['id']], 4) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===================================================
         STEP 4: HASIL RANKING
         =================================================== -->
    <div class="step-card mb-4">
        <div class="step-header">
            <div class="step-number">4</div>
            <div>
                <h5 class="mb-0">Hasil Ranking & Rekomendasi</h5>
                <small>Diurutkan dari V<sub>i</sub> terbesar ke terkecil</small>
            </div>
        </div>
        <div class="p-4">

            <!-- PODIUM Top 3 -->
            <?php if (count($ranking) >= 3): ?>
            <div class="row g-3 mb-4">
                <?php
                $medals  = ['🥇', '🥈', '🥉'];
                $classes = ['rank-gold', 'rank-silver', 'rank-bronze'];
                $labels  = ['Terbaik', 'Runner-up', 'Posisi 3'];
                for ($i = 0; $i < min(3, count($ranking)); $i++):
                    $r = $ranking[$i];
                ?>
                <div class="col-md-4">
                    <div class="podium-card <?= $classes[$i] ?>">
                        <span class="podium-medal"><?= $medals[$i] ?></span>
                        <div class="fw-bold mb-1"><?= htmlspecialchars($r['laptop']['nama']) ?></div>
                        <div class="text-muted small mb-2"><?= htmlspecialchars($r['laptop']['merek']) ?></div>
                        <div class="podium-score text-gradient"><?= number_format($r['Vi'], 4) ?></div>
                        <div class="small text-muted mt-1"><?= $labels[$i] ?></div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
            <?php endif; ?>

            <!-- Tabel Ranking Lengkap -->
            <div class="table-responsive">
                <table class="table-custom w-100">
                    <thead>
                        <tr>
                            <th class="text-center">Rank</th>
                            <th>Laptop</th>
                            <th>Merek</th>
                            <th class="text-center">Nilai V<sub>i</sub></th>
                            <th class="text-center">Skor Bar</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $max_vi = $ranking[0]['Vi'];
                        foreach ($ranking as $r):
                            $persen = ($max_vi > 0) ? ($r['Vi'] / $max_vi * 100) : 0;
                            $ket    = match($r['rank']) {
                                1 => '<span class="badge bg-warning">⭐ Direkomendasikan</span>',
                                2 => '<span class="badge bg-secondary">👍 Sangat Baik</span>',
                                3 => '<span class="badge bg-info">✅ Baik</span>',
                                default => '<span class="badge bg-secondary">Cukup</span>',
                            };
                        ?>
                        <tr class="<?= $r['rank'] <= 3 ? 'rank-'.$r['rank'] : '' ?>">
                            <td class="text-center fw-bold">
                                <?php if ($r['rank'] == 1): ?>🥇
                                <?php elseif ($r['rank'] == 2): ?>🥈
                                <?php elseif ($r['rank'] == 3): ?>🥉
                                <?php else: ?>#<?= $r['rank'] ?>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($r['laptop']['nama']) ?></td>
                            <td>
                                <span class="badge bg-primary">
                                    <?= htmlspecialchars($r['laptop']['merek']) ?>
                                </span>
                            </td>
                            <td class="text-center fw-bold"><?= number_format($r['Vi'], 4) ?></td>
                            <td style="min-width:120px">
                                <div class="progress" style="height:8px;border-radius:4px">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width:<?= number_format($persen,1) ?>%;background:var(--grad-main)"></div>
                                </div>
                                <small class="text-muted"><?= number_format($persen,1) ?>%</small>
                            </td>
                            <td class="text-center"><?= $ket ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Rekomendasi Box -->
            <?php $terbaik = $ranking[0]; ?>
            <div class="rekomendasi-box mt-4">
                <div class="d-flex align-items-center gap-3" style="position:relative;z-index:1">
                    <div style="font-size:3rem">🏆</div>
                    <div>
                        <div class="fw-bold fs-5" style="color:var(--warning)">
                            Rekomendasi Terbaik: <?= htmlspecialchars($terbaik['laptop']['nama']) ?>
                        </div>
                        <div style="color:var(--text-secondary)">
                            Merek: <strong style="color:var(--text)"><?= htmlspecialchars($terbaik['laptop']['merek']) ?></strong> &bull;
                            Nilai Preferensi: <strong style="color:var(--text)"><?= number_format($terbaik['Vi'], 4) ?></strong>
                            &bull; Dari <?= count($laptops) ?> laptop yang dibandingkan
                        </div>
                        <div class="mt-1 small" style="color:var(--text-muted)">
                            <?= htmlspecialchars($terbaik['laptop']['deskripsi'] ?? 'Laptop ini memiliki nilai tertinggi berdasarkan perhitungan SAW.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol -->
    <div class="d-flex gap-2 mb-4">
        <a href="index.php" class="btn btn-primary-custom">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Bandingkan Laptop Lain
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-1"></i> Cetak Hasil
        </button>
        <a href="../index.php" class="btn btn-outline-primary">
            <i class="bi bi-house me-1"></i> Dashboard
        </a>
    </div>

    <?php endif; ?>
    <?php endif; ?>
</div>

<!-- ===== Styles for selection cards ===== -->
<style>
.laptop-select-card {
    border: 1.5px solid var(--border);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    background: var(--bg-card);
}
.laptop-select-card:hover {
    border-color: var(--border-hover);
    background: rgba(99,102,241,0.04);
}
.laptop-select-card.selected {
    border-color: var(--primary);
    background: rgba(99,102,241,0.08);
    box-shadow: 0 0 16px rgba(99,102,241,0.12);
}
.laptop-select-card.disabled-card {
    opacity: 0.45;
    cursor: not-allowed !important;
}
.form-check-input:checked {
    background-color: var(--primary);
    border-color: var(--primary);
}
.form-check-input {
    background-color: rgba(99,102,241,0.1);
    border-color: var(--border);
    cursor: pointer;
}
</style>

<!-- ===== JavaScript for selection UI ===== -->
<script>
function updateCounter() {
    const checked = document.querySelectorAll('.laptop-checkbox:checked').length;
    const badge = document.getElementById('counterBadge');
    const btn = document.getElementById('btnHitung');
    const btnCount = document.getElementById('btnCount');
    
    if (badge) badge.textContent = checked + ' dipilih';
    if (btnCount) btnCount.textContent = '(' + checked + ' laptop)';
    
    if (btn) {
        btn.disabled = (checked < 2);
        if (checked < 2) {
            btn.title = 'Pilih minimal 2 laptop';
        } else {
            btn.title = '';
        }
    }
}

function toggleCardStyle(checkbox, id) {
    const card = document.getElementById('card_' + id);
    if (card) {
        card.classList.toggle('selected', checkbox.checked);
    }
}

function selectAll() {
    document.querySelectorAll('.laptop-checkbox:not(:disabled)').forEach(cb => {
        cb.checked = true;
        toggleCardStyle(cb, cb.value);
    });
    updateCounter();
}

function deselectAll() {
    document.querySelectorAll('.laptop-checkbox').forEach(cb => {
        cb.checked = false;
        toggleCardStyle(cb, cb.value);
    });
    updateCounter();
}

function filterLaptops() {
    const query = document.getElementById('searchLaptop').value.toLowerCase();
    document.querySelectorAll('.laptop-item').forEach(item => {
        const nama  = item.getAttribute('data-nama');
        const merek = item.getAttribute('data-merek');
        const match = nama.includes(query) || merek.includes(query);
        item.style.display = match ? '' : 'none';
    });
}

// Disable cards with incomplete data visually
document.querySelectorAll('.laptop-checkbox:disabled').forEach(cb => {
    const card = cb.closest('.laptop-select-card');
    if (card) card.classList.add('disabled-card');
    const label = cb.closest('label');
    if (label) label.style.cursor = 'not-allowed';
});

// Form validation
const form = document.getElementById('sawForm');
if (form) {
    form.addEventListener('submit', function(e) {
        const checked = document.querySelectorAll('.laptop-checkbox:checked').length;
        if (checked < 2) {
            e.preventDefault();
            alert('⚠️ Pilih minimal 2 laptop untuk dibandingkan!');
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
