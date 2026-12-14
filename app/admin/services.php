<form class="form service-editor" method="post" action="<?= e(adminUrl('services')) ?>">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <?php foreach ($services as $key => $item): ?>
        <div class="field panel admin-editor"><label class="admin-service-label" for="<?= e($key) ?>"><?php icon($item['icon']); ?><?= e($item['name']) ?></label><textarea rows="7" id="<?= e($key) ?>" name="<?= e($key) ?>" maxlength="2500" required><?= e($item['description']) ?></textarea></div>
    <?php endforeach; ?>
    <div class="wide admin-form-actions"><button class="button button-primary" type="submit">Save Descriptions</button></div>
</form>
