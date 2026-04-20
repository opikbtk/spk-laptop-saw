    <!-- ===== FLASH MESSAGES ===== -->
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert-float alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert-float alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
</main>

<!-- ===== FOOTER ===== -->
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <div class="d-flex align-items-center gap-2 justify-content-center justify-content-md-start">
                    <i class="bi bi-laptop fs-4" style="color:var(--primary)"></i>
                    <div>
                        <span class="fw-bold" style="color:var(--text)">SPK Laptop</span>
                        <span style="color:var(--text-muted)"> — Metode SAW</span>
                        <div style="color:var(--text-muted);font-size:.75rem">Sistem Pendukung Keputusan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small style="color:var(--text-muted)">
                    <i class="bi bi-mortarboard-fill me-1"></i>
                    Tugas Kuliah &bull; Semester 6 &bull; <?= date('Y') ?>
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ===== Auto-hide alerts after 4 seconds =====
document.querySelectorAll('.alert-float').forEach(alert => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 4000);
});

// ===== Navbar scroll effect =====
const navbar = document.getElementById('mainNavbar');
const handleScroll = () => {
    navbar.classList.toggle('scrolled', window.scrollY > 15);
};
window.addEventListener('scroll', handleScroll, { passive: true });
handleScroll();

// ===== Intersection Observer for fade-in animations =====
const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -40px 0px' };
const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            fadeObserver.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe elements that should animate in
document.querySelectorAll('.step-card, .podium-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
    fadeObserver.observe(el);
});

// ===== Smooth number counting animation for stat cards =====
document.querySelectorAll('.stat-number').forEach(el => {
    const target = parseFloat(el.textContent);
    if (isNaN(target)) return;
    const suffix = el.innerHTML.replace(/[\d.,]+/, '');
    const duration = 1200;
    const start = performance.now();

    const animate = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 4); // easeOutQuart
        const current = Math.floor(target * eased);
        el.innerHTML = current + suffix;
        if (progress < 1) requestAnimationFrame(animate);
        else el.innerHTML = target + suffix;
    };
    requestAnimationFrame(animate);
});

// ===== Delete confirmation with custom styling =====
document.querySelectorAll('a[onclick*="confirm"]').forEach(link => {
    link.removeAttribute('onclick');
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const name = this.closest('tr')?.querySelector('.fw-semibold')?.textContent || 'item ini';
        if (confirm(`⚠️ Yakin hapus "${name}"?\nData yang dihapus tidak bisa dikembalikan.`)) {
            window.location.href = this.href;
        }
    });
});

// ===== Active progress bar animation =====
document.querySelectorAll('.progress-bar').forEach(bar => {
    const width = bar.style.width;
    bar.style.width = '0%';
    setTimeout(() => { bar.style.width = width; }, 300);
});
</script>
</body>
</html>
