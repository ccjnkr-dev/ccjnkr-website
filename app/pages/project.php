<?php $intro = $project['description']; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container detail-layout">
        <div class="section-heading">
            <p class="eyebrow"><?= e(PROJECT_CATEGORIES[$project['category']]) ?><?= $project['is_sample'] ? ' · Sample project' : '' ?></p>
            <h2>Project Details</h2>
            <p class="preserve-lines"><?= e($project['details']) ?></p>
            <h3><?= $project['is_sample'] ? 'Example Technologies' : 'Technologies Used' ?></h3>
            <p><?= e($project['technologies']) ?></p>
            <div class="actions">
                <?php if (httpsUrl($project['website'])): ?><a class="button button-primary" href="<?= e($project['website']) ?>"><?= $project['is_sample'] ? 'View Demo' : 'Visit Website' ?> <?php icon('external'); ?></a><?php endif; ?>
                <a class="link-arrow" href="<?= e(pageUrl($project['is_sample'] ? 'sample-projects' : 'projects')) ?>"><?= $project['is_sample'] ? 'All Sample Projects' : 'All Completed Projects' ?> <?php icon('arrow'); ?></a>
            </div>
        </div>
        <img class="detail-image" width="1200" height="800" src="<?= e(projectImage($project['image_url'])) ?>" alt="<?= e($project['title']) ?>">
    </div>
</section>
