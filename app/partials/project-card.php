<article class="project-card">
    <a class="project-image" tabindex="-1" aria-hidden="true" href="<?= e(pageUrl('project', ['id' => $item['id']])) ?>">
        <img src="<?= e(projectImage($item['image_url'])) ?>" alt="" width="660" height="410" loading="lazy">
        <span class="project-cursor-ring" aria-hidden="true"></span>
    </a>
    <div class="project-copy">
        <p class="category"><?= e(PROJECT_CATEGORIES[$item['category']]) ?><?php if ($item['is_sample']): ?><span class="sample-tag">Sample project</span><?php endif; ?></p>
        <h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p>
        <a class="link-arrow" href="<?= e(pageUrl('project', ['id' => $item['id']])) ?>" aria-label="Project details for <?= e($item['title']) ?>">Project Details <?php arrowRelay(); ?></a>
        <?php if (httpsUrl($item['website'])): ?><a class="link-arrow" href="<?= e($item['website']) ?>"><?= $item['is_sample'] ? 'View Demo' : 'Visit Website' ?> <?php icon('external'); ?></a><?php endif; ?>
    </div>
    <span class="card-spotlight" aria-hidden="true"></span>
</article>
