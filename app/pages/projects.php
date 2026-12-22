<?php
$samples = $page === 'sample-projects';
$intro = $samples
    ? 'Examples of websites, business systems and computer support services we can provide.'
    : 'Websites, systems and computer support work completed by CCJNKR.';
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
        <?php elseif ($samples): ?><p>No sample projects listed yet.</p>
        <?php else: ?><p>No completed projects listed yet. Browse our <a class="link-arrow" href="<?= e(pageUrl('sample-projects')) ?>">Sample Projects</a>.</p><?php endif; ?>
    </div>
</section>
