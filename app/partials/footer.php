</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand" href="<?= e(pageUrl()) ?>"><img src="<?= e(assetUrl('brand-mark.png')) ?>" alt="CCJNKR IT Solutions" width="576" height="216"></a>
            <p>Website development and computer support for small businesses and individuals.</p>
        </div>
        <div><h2>Company</h2>
            <a href="<?= e(pageUrl('about')) ?>">About Us</a>
            <a href="<?= e(pageUrl('organization')) ?>">Our Organization</a>
            <a href="<?= e(pageUrl('projects')) ?>">Projects</a>
            <a href="<?= e(pageUrl('sample-projects')) ?>">Sample Projects</a>
            <a href="<?= e(pageUrl('contact')) ?>">Contact Us</a>
        </div>
        <div><h2>Services</h2>
            <?php foreach (SERVICES as $key => $item): ?><a href="<?= e(pageUrl('service', ['type' => $key])) ?>"><?= e($item['name']) ?></a><?php endforeach; ?>
        </div>
        <div><h2>Contact</h2><?php require __DIR__ . '/contact-details.php'; ?></div>
    </div>
    <div class="container footer-base"><small>© <?= date('Y') ?> CCJNKR IT Solutions</small></div>
</footer>
</body>
</html>
