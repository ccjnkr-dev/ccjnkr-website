<?php $intro = 'Website development and computer support for small businesses and individuals.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section"><div class="container service-grid">
    <?php foreach ($services as $key => $item) require dirname(__DIR__) . '/partials/service-card.php'; ?>
</div></section>
<?php require dirname(__DIR__) . '/partials/contact-cta.php'; ?>
