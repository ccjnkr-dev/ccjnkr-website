<?php
$info = config();
$hasEmail = filter_var($info['email'], FILTER_VALIDATE_EMAIL);
$tel = preg_replace('/[^+\d]/', '', $info['phone']);
?>
<dl class="contact-details">
    <div><dt>Email</dt><dd><?php if ($hasEmail): ?><a href="mailto:<?= e($info['email']) ?>"><?= e($info['email']) ?></a><?php else: ?>To be announced<?php endif; ?></dd></div>
    <div><dt>Contact number</dt><dd><?php if ($tel): ?><a href="tel:<?= e($tel) ?>"><?= e($info['phone']) ?></a><?php else: ?>To be announced<?php endif; ?></dd></div>
    <div><dt>Facebook</dt><dd><?php if (httpsUrl($info['facebook'])): ?><a href="<?= e($info['facebook']) ?>"><?= e($info['facebook_name'] ?: 'CCJNKR on Facebook') ?></a><?php else: ?>To be announced<?php endif; ?></dd></div>
    <div><dt>Service area</dt><dd><?= e($info['service_area'] ?: 'To be announced') ?></dd></div>
</dl>
