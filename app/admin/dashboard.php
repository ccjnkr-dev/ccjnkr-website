<?php $total = array_sum($stats); ?>
<section class="admin-summary" aria-label="Inquiry summary">
    <div>
        <p>Total Inquiries</p>
        <strong><span class="visually-hidden"><?= e($total) ?></span><span data-count-up aria-hidden="true"><?= e($total) ?></span></strong>
    </div>
    <?php if ($total): ?>
        <div class="admin-summary-chart" aria-hidden="true">
            <?php foreach (STATUSES as $status): ?>
                <?php if (!empty($stats[$status])): ?>
                    <span data-status="<?= e($status) ?>" style="--count: <?= e((int) $stats[$status]) ?>"></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<div class="stats-grid">
    <?php foreach (STATUSES as $status): ?>
        <a class="stat" data-status="<?= e($status) ?>" href="<?= e(adminUrl('inquiries', ['status' => $status])) ?>">
            <span class="stat-label"><?= e($status) ?></span><strong><?= e((int) ($stats[$status] ?? 0)) ?></strong>
        </a>
    <?php endforeach; ?>
</div>
<section class="admin-list" aria-labelledby="recent-inquiries">
    <div class="admin-section-heading"><h2 id="recent-inquiries">Recent Inquiries</h2><a class="link-arrow" href="<?= e(adminUrl('inquiries')) ?>">All Inquiries <?php icon('arrow'); ?></a></div>
    <?php require __DIR__ . '/inquiry-table.php'; ?>
</section>
