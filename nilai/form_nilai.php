<?php
/**
 * Form Partial: Input Nilai satu Laptop terhadap semua Kriteria
 * Di-include oleh nilai/index.php
 * Variabel yang dibutuhkan: $laptop_aktif, $list_kriteria, $conn
 * 
 * FITUR: Jika kriteria = "Processor", tampilkan dropdown processor
 *        dengan auto-fill skor benchmark dari tabel processor_benchmark
 */

// Ambil nilai yang sudah ada untuk laptop ini
$nilai_existing = [];
$res_nilai = mysqli_query($conn, 
    "SELECT kriteria_id, nilai FROM nilai_alternatif WHERE laptop_id = {$laptop_aktif['id']}");
while ($rv = mysqli_fetch_assoc($res_nilai)) {
    $nilai_existing[$rv['kriteria_id']] = $rv['nilai'];
}

// Ambil data processor benchmark (jika tabel ada)
$processor_list = [];
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'processor_benchmark'");
if (mysqli_num_rows($check_table) > 0) {
    $res_proc = mysqli_query($conn, 
        "SELECT * FROM processor_benchmark ORDER BY brand ASC, kategori ASC, skor ASC");
    while ($p = mysqli_fetch_assoc($res_proc)) {
        $processor_list[] = $p;
    }
}
?>

<form method="POST" action="save.php">
    <input type="hidden" name="laptop_id" value="<?= $laptop_aktif['id'] ?>">

    <div class="row g-3">
        <?php foreach ($list_kriteria as $idx => $kr): ?>
        <?php
        // Deteksi apakah kriteria ini adalah Processor
        $is_processor = (stripos($kr['nama'], 'processor') !== false || stripos($kr['nama'], 'prosesor') !== false);
        $field_id = 'nilai_' . $laptop_aktif['id'] . '_' . $kr['id'];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="p-3 rounded-3" style="border:1.5px solid var(--border);transition:.2s"
                 onmouseover="this.style.borderColor='var(--border-hover)'"
                 onmouseout="this.style.borderColor='var(--border)'">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0 fw-semibold">
                        <span class="badge bg-secondary me-1" style="font-size:.6rem">C<?= $idx+1 ?></span>
                        <?= htmlspecialchars($kr['nama']) ?>
                    </label>
                    <span class="badge <?= $kr['tipe']==='benefit' ? 'badge-benefit' : 'badge-cost' ?> badge-custom">
                        <?= $kr['tipe'] ?>
                    </span>
                </div>

                <?php if ($is_processor && !empty($processor_list)): ?>
                <!-- ===== PROCESSOR DROPDOWN ===== -->
                <select class="form-select mb-2" id="proc_select_<?= $field_id ?>"
                        onchange="fillProcessorScore(this, '<?= $field_id ?>')">
                    <option value="">— Pilih Processor —</option>
                    <?php
                    $current_brand = '';
                    foreach ($processor_list as $proc):
                        // Group by brand
                        if ($proc['brand'] !== $current_brand):
                            if ($current_brand !== '') echo '</optgroup>';
                            $current_brand = $proc['brand'];
                            echo '<optgroup label="━━━ ' . $current_brand . ' ━━━">';
                        endif;
                        $selected = (isset($nilai_existing[$kr['id']]) && intval($nilai_existing[$kr['id']]) == $proc['skor']) 
                                    ? 'selected' : '';
                    ?>
                    <option value="<?= $proc['skor'] ?>" <?= $selected ?>
                            data-kategori="<?= $proc['kategori'] ?>"
                            data-keterangan="<?= htmlspecialchars($proc['keterangan']) ?>">
                        <?= htmlspecialchars($proc['nama']) ?> — Skor: <?= $proc['skor'] ?> (<?= $proc['kategori'] ?>)
                    </option>
                    <?php endforeach; ?>
                    <?php if ($current_brand !== '') echo '</optgroup>'; ?>
                </select>

                <!-- Score field (readonly, auto-filled) -->
                <div class="input-group">
                    <input type="number" 
                           class="form-control"
                           name="nilai[<?= $kr['id'] ?>]"
                           id="<?= $field_id ?>"
                           step="1"
                           min="0" max="100"
                           value="<?= $nilai_existing[$kr['id']] ?? '' ?>"
                           placeholder="Skor otomatis dari dropdown..."
                           readonly
                           required>
                    <span class="input-group-text small" style="color:var(--text-muted)">Score</span>
                </div>

                <!-- Processor info -->
                <div class="mt-1" id="proc_info_<?= $field_id ?>">
                    <?php if (isset($nilai_existing[$kr['id']])): ?>
                    <small style="color:var(--primary)">
                        <i class="bi bi-cpu me-1"></i> Skor saat ini: <?= intval($nilai_existing[$kr['id']]) ?>
                    </small>
                    <?php else: ?>
                    <small style="color:var(--text-muted)">
                        <i class="bi bi-info-circle me-1"></i> Pilih processor dari dropdown di atas
                    </small>
                    <?php endif; ?>
                </div>

                <?php else: ?>
                <!-- ===== INPUT BIASA (Harga, RAM, Storage, Berat) ===== -->
                <div class="input-group">
                    <input type="number" 
                           class="form-control"
                           name="nilai[<?= $kr['id'] ?>]"
                           id="<?= $field_id ?>"
                           step="0.01"
                           min="0"
                           value="<?= $nilai_existing[$kr['id']] ?? '' ?>"
                           placeholder="Nilai..."
                           required>
                    <?php if (!empty($kr['satuan'])): ?>
                    <span class="input-group-text small" style="color:var(--text-muted)"><?= htmlspecialchars($kr['satuan']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-text small">
                    <?= $kr['tipe']==='benefit' ? '↑ Semakin besar semakin baik' : '↓ Semakin kecil semakin baik' ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-save me-2"></i> Simpan Nilai
        </button>
        <a href="../nilai/index.php" class="btn btn-outline-secondary">
            <i class="bi bi-x me-1"></i> Batal
        </a>
    </div>
</form>

<script>
/**
 * Auto-fill skor processor dari dropdown
 */
function fillProcessorScore(selectEl, fieldId) {
    const scoreInput = document.getElementById(fieldId);
    const infoDiv = document.getElementById('proc_info_' + fieldId);
    
    if (selectEl.value) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const skor = selectEl.value;
        const kategori = selectedOption.getAttribute('data-kategori');
        const keterangan = selectedOption.getAttribute('data-keterangan');
        
        // Fill score
        scoreInput.value = skor;
        
        // Color coding by kategori
        const colors = {
            'Entry': 'var(--text-muted)',
            'Mid': 'var(--info)',
            'High': 'var(--success)',
            'Ultra': 'var(--warning)'
        };
        const color = colors[kategori] || 'var(--primary)';
        
        // Update info
        infoDiv.innerHTML = `
            <small style="color:${color}">
                <i class="bi bi-cpu-fill me-1"></i>
                <strong>Skor: ${skor}</strong> · ${kategori} Level
                <span style="color:var(--text-muted)"> — ${keterangan}</span>
            </small>`;
        
        // Pulse animation on score field
        scoreInput.style.transition = 'all 0.3s';
        scoreInput.style.borderColor = color;
        scoreInput.style.boxShadow = `0 0 12px ${color}40`;
        setTimeout(() => {
            scoreInput.style.borderColor = '';
            scoreInput.style.boxShadow = '';
        }, 1500);
    } else {
        scoreInput.value = '';
        infoDiv.innerHTML = `
            <small style="color:var(--text-muted)">
                <i class="bi bi-info-circle me-1"></i> Pilih processor dari dropdown di atas
            </small>`;
    }
}
</script>
