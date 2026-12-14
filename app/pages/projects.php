<?php
$intro = 'Explore examples of websites, web applications, custom systems, and computer support.';
require dirname(__DIR__) . '/partials/page-intro.php';
$filter = isset(PROJECT_CATEGORIES[$slug]) ? $slug : '';
$visibleProjects = $filter ? array_filter($projects, static fn(array $item): bool => $item['category'] === $filter) : $projects;
?>
<section class="section motion-section">
    <div class="container">
        <nav class="filters" aria-label="Filter projects">
            <?php foreach (['' => 'All Projects'] + PROJECT_CATEGORIES as $key => $label): ?>
                <a href="<?= e(pageUrl('projects', $key ? ['type' => $key] : [])) ?>" <?= $filter === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($visibleProjects): ?><div class="project-grid"><?php foreach ($visibleProjects as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php else: ?><p>No projects are listed in this category yet.</p><?php endif; ?>
    </div>
</section>
