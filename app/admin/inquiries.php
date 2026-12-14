<nav class="filters" aria-label="Filter inquiries">
    <?php foreach (['', ...STATUSES] as $status): ?>
        <a href="<?= e(adminUrl('inquiries', $status ? ['status' => $status] : [])) ?>" <?= $filter === $status ? 'aria-current="page"' : '' ?>><?= e($status ?: 'All') ?></a>
    <?php endforeach; ?>
</nav>
<?php require __DIR__ . '/inquiry-table.php'; ?>
<?php if ($number > 1 || $hasNext): ?>
<nav class="actions admin-pagination" aria-label="Inquiry pages">
    <?php if ($number > 1): ?><a class="link-arrow" href="<?= e(adminUrl('inquiries', ['status' => $filter, 'p' => $number - 1])) ?>">Previous Page</a><?php endif; ?>
    <?php if ($hasNext): ?><a class="link-arrow" href="<?= e(adminUrl('inquiries', ['status' => $filter, 'p' => $number + 1])) ?>">Next Page</a><?php endif; ?>
</nav>
<?php endif; ?>
