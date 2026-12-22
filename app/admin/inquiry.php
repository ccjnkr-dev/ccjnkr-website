<a class="link-arrow back-link" href="<?= e(adminUrl('inquiries')) ?>">Back to Inquiries</a>
<div class="admin-detail">
    <section class="panel admin-editor"><h2>Customer and Project</h2>
        <dl class="contact-details admin-inquiry-details">
            <div><dt>Full name</dt><dd><?= e($inquiry['full_name']) ?></dd></div>
            <div><dt>Email address</dt><dd><a href="mailto:<?= e($inquiry['email']) ?>"><?= e($inquiry['email']) ?></a></dd></div>
            <div><dt>Contact number</dt><dd><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $inquiry['phone'])) ?>"><?= e($inquiry['phone']) ?></a></dd></div>
            <?php if (facebookProfileUrl($inquiry['facebook_url'] ?? '')): ?>
                <div><dt>Facebook</dt><dd><a href="<?= e($inquiry['facebook_url']) ?>" rel="noreferrer">Open Facebook profile <?php icon('external'); ?></a></dd></div>
            <?php endif; ?>
            <?php if ($inquiry['company'] !== ''): ?><div><dt>Company</dt><dd><?= e($inquiry['company']) ?></dd></div><?php endif; ?>
            <div><dt>Service</dt><dd><?= e(INQUIRY_SERVICES[$inquiry['service']]) ?></dd></div>
            <?php if ($inquiry['budget'] !== ''): ?><div><dt>Budget</dt><dd><?= e($inquiry['budget']) ?></dd></div><?php endif; ?>
            <div><dt>Received</dt><dd><?= e($inquiry['created_at']) ?></dd></div>
            <div class="wide inquiry-requirements"><dt>Requirements</dt><dd class="preserve-lines"><?= e($inquiry['requirements']) ?></dd></div>
            <?php if ($inquiry['attachment_name']): ?><div class="wide"><dt>Attachment</dt><dd><a class="attachment-link" href="<?= e(adminUrl('attachment', ['id' => $id])) ?>"><?php icon('download'); ?><?= e($inquiry['attachment_name']) ?></a></dd></div><?php endif; ?>
        </dl>
    </section>
    <section class="panel admin-editor"><h2>Manage Inquiry</h2>
        <form class="form" method="post" action="<?= e(adminUrl('inquiry', ['id' => $id])) ?>">
            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="status">
            <div class="field wide"><label for="status">Status</label><select id="status" name="status">
                <?php foreach (STATUSES as $status): ?><option <?= $status === $inquiry['status'] ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?>
            </select></div>
            <div class="wide"><button class="button button-primary" type="submit">Save Status</button></div>
        </form>
        <p class="notification-state">Email notification <span class="status-pill" data-status="<?= e($inquiry['notification']) ?>"><?= e($inquiry['notification']) ?></span></p>
        <?php if (in_array($inquiry['notification'], ['Failed', 'Unconfigured', 'Pending'], true)): ?>
            <form method="post" action="<?= e(adminUrl('inquiry', ['id' => $id])) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="notify">
                <button class="button button-outline" type="submit">Retry Notification</button>
            </form>
        <?php endif; ?>
    </section>
</div>
