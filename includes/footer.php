    <!-- Footer -->
    <footer style="text-align: center; padding: 20px; color: #6C757D; border-top: 1px solid #DEE2E6; margin-top: 40px;">
        <p style="margin-bottom: 5px;">&copy; 2026 <strong>KeyTrack UNUGHA</strong>. Sistem Administrasi Peminjaman Kunci Ruangan.</p>
        <p style="margin-bottom: 0;">Universitas Nahdlatul Ulama Al Ghazali Cilacap</p>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global JS -->
    <script src="<?php echo isset($base_url) ? $base_url : '../'; ?>assets/js/app.js"></script>

    <!-- Page-specific JS -->
    <?php if (isset($page_js)): ?>
        <script src="<?php echo isset($base_url) ? $base_url : '../'; ?>assets/js/<?php echo $page_js; ?>"></script>
    <?php endif; ?>

    <script>
    // Auto-hide flash message after 3.5s
    document.addEventListener('DOMContentLoaded', function(){
        var f = document.getElementById('siteFlash');
        if(f){ setTimeout(function(){ f.style.transition='opacity .4s ease'; f.style.opacity=0; setTimeout(function(){ f.remove(); },500); }, 3500); }
    });
    </script>

</body>
</html>
