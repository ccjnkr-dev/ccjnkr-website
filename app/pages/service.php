<?php $intro = $service['description']; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container detail-layout">
        <div class="section-heading">
            <h2>Services Offered</h2>
            <ul class="feature-list"><?php foreach ($service['features'] as $feature): ?><li><?php icon('check'); ?><?= e($feature) ?></li><?php endforeach; ?></ul>
            <a class="button button-primary" href="<?= e(pageUrl('contact', ['type' => $slug])) ?>#inquiry">Request a Quote <?php icon('arrow'); ?></a>
        </div>
        <img class="detail-image" width="1200" height="800" src="<?= e(site('assets/' . $service['image'])) ?>" alt="<?= e($service['image_alt']) ?>">
    </div>
</section>
<section class="section section-light motion-section">
    <div class="container"><div class="section-heading"><h2>Benefits</h2></div><ul class="benefits">
    <?php foreach ($service['benefits'] as $benefit): ?><li class="panel"><?= e($benefit) ?></li><?php endforeach; ?>
    </ul></div>
</section>
