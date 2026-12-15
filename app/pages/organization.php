<?php $intro = 'Meet the six founders of CCJNKR IT Solutions.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container">
        <figure class="org-chart" aria-label="CCJNKR IT Solutions and its six founders">
            <figcaption><img src="<?= e(assetUrl('brand-mark.png')) ?>" width="576" height="216" alt="CCJNKR IT Solutions"></figcaption>
            <?php require dirname(__DIR__) . '/partials/founders.php'; ?>
        </figure>
    </div>
</section>
