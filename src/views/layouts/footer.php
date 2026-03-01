<?php if (AppConfig::isMobile()): ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (isset($js_code)): ?>
        <script><?= $js_code ?></script>
    <?php endif; ?>
</body>
</html>
