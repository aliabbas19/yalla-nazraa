</main>

<footer class="site-footer">
    <div class="wrap">
        <a class="brand" href="index.php">
            <img src="<?= asset('img/logo.png') ?>" alt="" width="46" height="46" loading="lazy">
            <span><?= e(config('site_name')) ?></span>
        </a>
        <nav aria-label="روابط أسفل الصفحة">
            <?php foreach ($menu as [$href, $label]): ?>
                <a href="<?= $href ?>"><?= $label ?></a>
            <?php endforeach; ?>
            <a href="index.php#about">عن الموقع</a>
        </nav>
        <?php if (config('footer_text')): ?>
            <p><?= e(config('footer_text')) ?></p>
        <?php endif; ?>
    </div>
</footer>

<script src="<?= asset('js/app.js') ?>"></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= asset($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
