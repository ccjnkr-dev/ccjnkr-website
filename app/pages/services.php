<?php $intro = 'From business websites and online stores to computer troubleshooting, upgrades and software installation.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section"><div class="container service-grid">
    <?php foreach ($services as $key => $item) require dirname(__DIR__) . '/partials/service-card.php'; ?>
</div></section>
<?php require dirname(__DIR__) . '/partials/contact-cta.php'; ?>
