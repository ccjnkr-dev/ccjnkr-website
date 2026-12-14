<div class="admin-list">
    <div class="admin-section-heading">
        <h2>Project Catalog</h2>
        <a class="button button-primary" href="<?= e(adminUrl('project')) ?>">Add Project <?php icon('arrow'); ?></a>
    </div>
    <?php if ($projects): ?>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Portfolio projects">
            <table>
                <thead><tr><th scope="col">Project</th><th scope="col">Category</th><th scope="col">Visibility</th><th scope="col">Featured</th></tr></thead>
                <tbody><?php foreach ($projects as $item): ?><tr>
                    <td><a class="table-link" href="<?= e(adminUrl('project', ['id' => $item['id']])) ?>"><?= e($item['title']) ?></a>
                        <?php if ($item['is_sample']): ?><small class="table-hint">Sample project</small><?php endif; ?></td>
                    <td><?= e(PROJECT_CATEGORIES[$item['category']]) ?></td>
                    <td><span class="status-pill" data-status="<?= $item['published'] ? 'Published' : 'Draft' ?>"><?= $item['published'] ? 'Published' : 'Draft' ?></span></td>
                    <td><?= $item['featured'] ? 'Yes' : 'No' ?></td>
                </tr><?php endforeach; ?></tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="admin-empty"><span class="admin-empty-icon"><?php icon('web'); ?></span><p>No portfolio projects yet.</p></div>
    <?php endif; ?>
</div>
