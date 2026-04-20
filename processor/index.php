<?php
/**
 * Halaman Referensi Benchmark Processor
 * Menampilkan tabel skor processor untuk referensi
 */

session_start();
require_once '../config/database.php';

$page_title = 'Referensi Processor';

// Cek apakah tabel processor_benchmark ada
$check = mysqli_query($conn, "SHOW TABLES LIKE 'processor_benchmark'");
$table_exists = (mysqli_num_rows($check) > 0);

$processors = [];
if ($table_exists) {
    $res = mysqli_query($conn, "SELECT * FROM processor_benchmark ORDER BY brand ASC, skor DESC");
    while ($row = mysqli_fetch_assoc($res)) {
        $processors[] = $row;
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon"><i class="bi bi-cpu"></i></div>
            <div>
                <h1 class="mb-0">Referensi Benchmark Processor</h1>
                <p>Tabel skor performa processor laptop (skala 55–98)</p>
            </div>
        </div>
    </div>

    <?php if (!$table_exists || empty($processors)): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Tabel <code>processor_benchmark</code> belum ada. Import ulang <code>database.sql</code> untuk membuat tabel ini.
    </div>
    <?php else: ?>

    <!-- Info Box -->
    <div class="card mb-4">
        <div class="card-body p-3">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3" style="background:rgba(100,116,139,0.08);border:1px solid rgba(100,116,139,0.15)">
                        <div class="fw-bold" style="color:var(--text-muted)">Entry</div>
                        <small style="color:var(--text-muted)">Skor 55–67</small>
                        <div class="small" style="color:var(--text-muted)">Tugas dasar & browsing</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3" style="background:rgba(96,165,250,0.08);border:1px solid rgba(96,165,250,0.15)">
                        <div class="fw-bold" style="color:var(--info)">Mid</div>
                        <small style="color:var(--info)">Skor 68–84</small>
                        <div class="small" style="color:var(--text-muted)">Kuliah & multitasking</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3" style="background:rgba(52,211,153,0.08);border:1px solid rgba(52,211,153,0.15)">
                        <div class="fw-bold" style="color:var(--success)">High</div>
                        <small style="color:var(--success)">Skor 75–90</small>
                        <div class="small" style="color:var(--text-muted)">Gaming & kreator konten</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 rounded-3" style="background:rgba(251,191,36,0.08);border:1px solid rgba(251,191,36,0.15)">
                        <div class="fw-bold" style="color:var(--warning)">Ultra</div>
                        <small style="color:var(--warning)">Skor 90–98</small>
                        <div class="small" style="color:var(--text-muted)">Workstation & flagship</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Processor -->
    <div class="row g-4">
        <?php
        // Group by brand
        $grouped = [];
        foreach ($processors as $p) {
            $grouped[$p['brand']][] = $p;
        }
        
        foreach ($grouped as $brand => $procs):
            $brand_color = ($brand === 'Intel') ? '#0071c5' : '#ed1c24';
            $brand_icon  = ($brand === 'Intel') ? 'bi-cpu' : 'bi-cpu-fill';
        ?>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi <?= $brand_icon ?>" style="color:<?= $brand_color ?>"></i>
                    <span><?= $brand ?></span>
                    <span class="badge bg-secondary rounded-pill ms-auto"><?= count($procs) ?> processor</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table-custom w-100">
                            <thead>
                                <tr>
                                    <th>Processor</th>
                                    <th class="text-center">Kategori</th>
                                    <th class="text-center">Skor</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($procs as $p):
                                    $kat_colors = [
                                        'Entry' => 'var(--text-muted)',
                                        'Mid'   => 'var(--info)',
                                        'High'  => 'var(--success)',
                                        'Ultra' => 'var(--warning)',
                                    ];
                                    $color = $kat_colors[$p['kategori']] ?? 'var(--text)';
                                ?>
                                <tr>
                                    <td class="fw-semibold" style="font-size:.82rem"><?= htmlspecialchars($p['nama']) ?></td>
                                    <td class="text-center">
                                        <span class="badge px-2 py-1" style="background:<?= $color ?>15;color:<?= $color ?>;border:1px solid <?= $color ?>30;font-size:.7rem">
                                            <?= $p['kategori'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <strong style="color:<?= $color ?>;font-size:.95rem"><?= $p['skor'] ?></strong>
                                    </td>
                                    <td class="small" style="color:var(--text-muted)"><?= htmlspecialchars($p['keterangan']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>

    <div class="mt-3">
        <a href="../index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
