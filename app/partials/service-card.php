<article class="service-card <?= e($key) ?>">
    <div class="service-photo"><img src="<?= e(site('assets/' . $item['image'])) ?>" alt="" width="1120" height="747" loading="lazy"></div>
    <div class="service-card-copy">
        <span class="service-icon"><?php icon($item['icon']); ?></span>
        <h3><?= e($item['name']) ?></h3>
        <p><?= e($item['description']) ?></p>
        <ul class="service-highlights">
            <?php foreach (array_slice($item['features'], 0, 3) as $feature): ?><li><?= e($feature) ?></li><?php endforeach; ?>
        </ul>
        <div class="service-actions">
            <a class="button button-primary" href="<?= e(pageUrl('service', ['type' => $key])) ?>" aria-label="View Service: <?= e($item['name']) ?>">View Service <?php arrowRelay(); ?></a>
            <a class="link-arrow" href="<?= e(pageUrl('contact', ['type' => $key])) ?>#inquiry" aria-label="Request a quote for <?= e($item['name']) ?>">Request a Quote</a>
        </div>
    </div>
    <span class="card-spotlight" aria-hidden="true"></span>
</article>
