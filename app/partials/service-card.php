<article class="service-card <?= e($key) ?>">
    <div class="service-photo"><img src="<?= e(site('assets/' . $item['image'])) ?>" alt="" width="1120" height="747" loading="lazy"></div>
    <div class="service-card-copy">
        <span class="service-icon"><?php icon($item['icon']); ?></span>
        <h3><?= e($item['name']) ?></h3><p><?= e($item['description']) ?></p>
        <a class="link-arrow" href="<?= e(pageUrl('service', ['type' => $key])) ?>">Explore <?= e($item['name']) ?> <?php icon('arrow'); ?></a>
    </div>
    <span class="card-spotlight" aria-hidden="true"></span>
</article>
