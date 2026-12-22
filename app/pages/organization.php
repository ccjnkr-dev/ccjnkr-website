<?php $intro = 'Albert Kent Parantar founded CCJNKR IT Solutions with five co-founders.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container">
        <figure class="org-chart" aria-label="CCJNKR IT Solutions organizational chart">
            <figcaption class="brand-lockup">
                <img src="<?= e(assetUrl('webpage-logo.png')) ?>" alt="" width="160" height="160">
                <span>CCJNKR <small>IT Solutions</small></span>
            </figcaption>
            <?php
            $founderProfiles = array_filter(FOUNDERS, static fn(array $profile): bool => $profile['role'] === 'Founder');
            $founderListClass = 'org-chart-founder';
            require dirname(__DIR__) . '/partials/founders.php';

            $founderProfiles = array_filter(FOUNDERS, static fn(array $profile): bool => $profile['role'] === 'Co-Founder');
            $founderListClass = 'org-chart-cofounders';
            require dirname(__DIR__) . '/partials/founders.php';
            ?>
        </figure>
    </div>
</section>
