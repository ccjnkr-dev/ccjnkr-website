<a class="link-arrow back-link" href="<?= e(adminUrl('projects', $project['is_sample'] ? ['kind' => 'sample'] : [])) ?>">Back to Portfolio</a>
<?php if ($projectErrors): ?><ul class="notice error" role="alert"><?php foreach ($projectErrors as $message): ?><li><?= e($message) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form class="form panel admin-editor project-editor" method="post" action="<?= e(adminUrl('project', $id ? ['id' => $id] : ($showSamples ? ['kind' => 'sample'] : []))) ?>">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="save">
    <div class="field"><label for="category">Category</label><select id="category" name="category" required>
        <option value="">Choose a category</option>
        <?php foreach (PROJECT_CATEGORIES as $key => $label): ?><option value="<?= e($key) ?>" <?= ($project['category'] ?? '') === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select></div>
    <div class="field"><label for="project-type">Project Type</label><select id="project-type" name="is_sample" required>
        <option value="0" <?= !$project['is_sample'] ? 'selected' : '' ?>>Completed Project</option>
        <option value="1" <?= $project['is_sample'] ? 'selected' : '' ?>>Sample Project</option>
    </select></div>
    <?php foreach (PROJECT_FIELDS as $key => [$label, $max]): ?>
        <div class="field<?= in_array($key, ['description', 'details', 'technologies'], true) ? ' wide' : '' ?>"><label for="<?= e($key) ?>"><?= e($label) ?><?= $key === 'website' ? ' <small>(Optional)</small>' : '' ?></label>
        <?php if (in_array($key, ['description', 'details'], true)): ?>
            <textarea id="<?= e($key) ?>" name="<?= e($key) ?>" rows="<?= $key === 'details' ? '6' : '3' ?>" maxlength="<?= e($max) ?>" required><?= e($project[$key] ?? '') ?></textarea>
        <?php else: ?>
            <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="<?= $key === 'website' ? 'url' : 'text' ?>" maxlength="<?= e($max) ?>" value="<?= e($project[$key] ?? '') ?>" <?= $key === 'website' ? '' : 'required' ?>>
        <?php endif; ?>
        <?php if ($key === 'image_url'): ?><small>Use a file path such as assets/web-development.webp or a public HTTPS image URL.</small><?php endif; ?>
        </div>
    <?php endforeach; ?>
    <fieldset class="checkboxes wide">
        <legend>Publishing</legend>
        <?php foreach (['featured' => 'Feature on Homepage', 'published' => 'Publish Project'] as $key => $label): ?>
            <label><input type="checkbox" name="<?= e($key) ?>" value="1" <?= !empty($project[$key]) ? 'checked' : '' ?>> <?= e($label) ?></label>
        <?php endforeach; ?>
    </fieldset>
    <div class="wide admin-form-actions"><button class="button button-primary" type="submit">Save Project</button></div>
</form>
<?php if ($id): ?>
<details class="panel delete-panel"><summary>Delete Project</summary>
    <form method="post" action="<?= e(adminUrl('project', ['id' => $id])) ?>">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="delete">
        <label><input type="checkbox" name="confirm_delete" value="yes" required> Permanently delete this project.</label>
        <button class="button button-danger" type="submit">Delete Project</button>
    </form>
</details>
<?php endif; ?>
