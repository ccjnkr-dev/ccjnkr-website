<?php if ($inquiries): ?>
<div class="table-scroll" tabindex="0" role="region" aria-label="Inquiry list">
<table>
    <thead><tr><th scope="col">Customer</th><th scope="col">Status</th><th scope="col">Service</th><th scope="col">Received</th></tr></thead>
    <tbody><?php foreach ($inquiries as $item): ?><tr>
        <td><strong><?= e($item['full_name']) ?></strong><a class="table-link inquiry-reference" href="<?= e(adminUrl('inquiry', ['id' => $item['id']])) ?>">#<?= e($item['id']) ?></a></td>
        <td><span class="status-pill" data-status="<?= e($item['status']) ?>"><?= e($item['status']) ?></span></td>
        <td><?= e(INQUIRY_SERVICES[$item['service']]) ?></td>
        <td class="table-date"><?= e($item['created_at']) ?></td>
    </tr><?php endforeach; ?></tbody>
</table>
</div>
<?php else: ?>
    <div class="admin-empty"><span class="admin-empty-icon"><?php icon('inbox'); ?></span><p>No inquiries to display.</p></div>
<?php endif; ?>
