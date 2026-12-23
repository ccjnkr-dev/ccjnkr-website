<?php
$intro = 'Tell us about your website project or computer problem. You can also reach us with a general inquiry.';
require dirname(__DIR__) . '/partials/page-intro.php';
?>
<section class="section motion-section" id="inquiry">
    <div class="container contact-layout">
        <aside class="contact-panel">
            <h2>Contact Details</h2>
            <?php require dirname(__DIR__) . '/partials/contact-details.php'; ?>
        </aside>
        <div>
            <div class="section-heading">
                <h2>Request a Quote</h2>
                <p>We prepare your estimate after discussing the work you need.</p>
            </div>
            <?php if ($confirmation): ?><p class="notice success" role="status" tabindex="-1"><?= e($confirmation) ?></p><?php endif; ?>
            <?php if ($errors): ?><p class="notice error" role="alert" tabindex="-1"><?= e($errors['form'] ?? 'Check the fields below and try again.') ?></p><?php endif; ?>
            <form class="form inquiry-form"<?= $confirmation ? ' data-inquiry-confirmed' : '' ?> method="post" action="<?= e(pageUrl('contact')) ?>#inquiry">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <input type="hidden" name="request_key" value="<?= e(bin2hex(random_bytes(32))) ?>">
                <div hidden><label>Leave empty <input name="company_website" tabindex="-1" autocomplete="off"></label></div>
                <?php foreach (INQUIRY_FIELDS as $key => [$label, $max]):
                    $optional = $key === 'facebook_url';
                    $description = trim(($optional ? 'facebook-help ' : '') . (isset($errors[$key]) ? 'error-' . $key : ''));
                    $accessibility = ($description !== '' ? ' aria-describedby="' . e($description) . '"' : '')
                        . (isset($errors[$key]) ? ' aria-invalid="true"' : '');
                    $value = $fields[$key] ?? '';
                ?>
                    <div class="field <?= $key === 'requirements' ? 'wide' : '' ?>">
                        <label for="<?= e($key) ?>"><?= e($label) ?><?= $optional ? ' <small>(Optional)</small>' : '' ?></label>
                        <?php if ($key === 'service'): ?>
                            <select id="service" name="service" required<?= $accessibility ?>>
                                <option value="">Choose a service</option>
                                <?php foreach (INQUIRY_SERVICES as $option => $name): ?><option value="<?= e($option) ?>" <?= $value === $option ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
                            </select>
                        <?php elseif ($key === 'requirements'): ?>
                            <textarea rows="6" id="requirements" name="requirements" maxlength="<?= e($max) ?>" required<?= $accessibility ?>><?= e($value) ?></textarea>
                        <?php else:
                            $type = match ($key) {
                                'email' => 'email',
                                'phone' => 'tel',
                                'facebook_url' => 'url',
                                default => 'text'
                            };
                            $autocomplete = match ($key) {
                                'full_name' => 'name',
                                'email' => 'email',
                                'phone' => 'tel',
                                default => 'off'
                            };
                        ?>
                            <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="<?= e($type) ?>" autocomplete="<?= e($autocomplete) ?>" maxlength="<?= e($max) ?>" value="<?= e($value) ?>"<?= $optional ? '' : ' required' ?><?= $accessibility ?>>
                            <?php if ($optional): ?><small id="facebook-help">Add your profile link if you’d prefer a reply on Facebook.</small><?php endif; ?>
                        <?php endif; ?>
                        <?php if (isset($errors[$key])): ?><p class="field-error" id="error-<?= e($key) ?>"><?= e($errors[$key]) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <div class="wide">
                    <button class="button button-primary inquiry-submit" type="submit">
                        <span class="inquiry-submit-ready">Submit Inquiry <?php arrowRelay(); ?></span>
                        <span class="inquiry-submit-sending">Sending inquiry…</span>
                        <span class="inquiry-submit-sent">Sent <?php icon('check'); ?></span>
                    </button>
                    <span class="visually-hidden" role="status" data-inquiry-status></span>
                </div>
            </form>
        </div>
    </div>
</section>
