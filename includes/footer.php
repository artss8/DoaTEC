<?php
// Rodapé igual em todas as páginas (Arthur).
if (!defined('BASE_URL')) { exit; }
?>
</main>

<footer class="rodape-doatec py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 small">
        <span class="logo-doatec logo-rodape">
            <img src="<?= e(BASE_URL) ?>/assets/img/logo.svg" alt="" width="36" height="36">
            <span>Doa<span class="tec">TEC</span></span>
        </span>
        <span>Conectando solidariedade e comunidade.</span>
        <span>&copy; <?= date('Y') ?> Fatec Araraquara</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/app.js"></script>
</body>
</html>
