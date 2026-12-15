<?php
$samples = $page === 'sample-projects';
$intro = $samples
    ? 'Explore website and system concepts we can develop for your business.'
    : 'Explore completed websites, systems, and IT work delivered by CCJNKR.';
require dirname(__DIR__) . '/partials/page-intro.php';
$filter = isset(PROJECT_CATEGORIES[$slug]) ? $slug : '';
$visibleProjects = array_filter($projects, static fn(array $item): bool =>
    (bool) $item['is_sample'] === $samples && (!$filter || $item['category'] === $filter)
);
?>
<section class="section motion-section">
    <div class="container">
        <nav class="filters catalog-tabs" aria-label="Portfolio sections">
            <a href="<?= e(pageUrl('projects')) ?>" <?= !$samples ? 'aria-current="page"' : '' ?>>Completed Projects</a>
            <a href="<?= e(pageUrl('sample-projects')) ?>" <?= $samples ? 'aria-current="page"' : '' ?>>Sample Projects</a>
        </nav>
        <?php if ($visibleProjects || $filter): ?><nav class="filters" aria-label="Filter by project category">
            <?php foreach (['' => 'All Categories'] + PROJECT_CATEGORIES as $key => $label): ?>
                <a href="<?= e(pageUrl($page, $key ? ['type' => $key] : [])) ?>" <?= $filter === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav><?php endif; ?>
        <?php if ($visibleProjects): ?><div class="project-grid"><?php foreach ($visibleProjects as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php elseif ($filter): ?><p>No projects are listed in this category yet.</p>
        <?php elseif ($samples): ?><p>Sample projects will be added here.</p>
        <?php else: ?><p>Completed projects will be added here. See what we can build in <a class="link-arrow" href="<?= e(pageUrl('sample-projects')) ?>">Sample Projects</a>.</p><?php endif; ?>
    </div>
</section>
