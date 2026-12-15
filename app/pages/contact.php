<?php
$intro = 'Tell us what you’re working on, ask a question, or request a quotation.';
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
                <h2>Request a Quotation</h2>
                <p>Fields marked optional can be left blank.</p>
            </div>
            <?php if ($confirmation): ?><p class="notice success" role="status" tabindex="-1"><?= e($confirmation) ?></p><?php endif; ?>
            <?php if ($errors): ?><p class="notice error" role="alert" tabindex="-1"><?= e($errors['form'] ?? 'Check the fields below and try again.') ?></p><?php endif; ?>
            <form class="form inquiry-form" method="post" enctype="multipart/form-data" action="<?= e(pageUrl('contact')) ?>#inquiry">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <input type="hidden" name="request_key" value="<?= e(bin2hex(random_bytes(32))) ?>">
                <div hidden><label>Leave empty <input name="company_website" tabindex="-1" autocomplete="off"></label></div>
                <?php foreach (INQUIRY_FIELDS as $key => [$label, $max]):
                    $optional = in_array($key, ['company', 'budget'], true);
                    $invalid = isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="error-' . $key . '"' : '';
                    $value = $fields[$key] ?? '';
                ?>
                    <div class="field <?= $key === 'requirements' ? 'wide' : '' ?>">
                        <label for="<?= e($key) ?>"><?= e($label) ?><?= $optional ? ' <small>(Optional)</small>' : '' ?></label>
                        <?php if ($key === 'service'): ?>
                            <select id="service" name="service" required<?= $invalid ?>>
                                <option value="">Choose a service</option>
                                <?php foreach (INQUIRY_SERVICES as $option => $name): ?><option value="<?= e($option) ?>" <?= $value === $option ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
                            </select>
                        <?php elseif ($key === 'requirements'): ?>
                            <textarea rows="6" id="requirements" name="requirements" maxlength="<?= e($max) ?>" required<?= $invalid ?>><?= e($value) ?></textarea>
                        <?php else:
                            $type = match ($key) {
                                'email' => 'email',
                                'phone' => 'tel',
                                default => 'text'
                            };
                            $autocomplete = match ($key) {
                                'full_name' => 'name',
                                'email' => 'email',
                                'phone' => 'tel',
                                'company' => 'organization',
                                default => 'off'
                            };
                        ?>
                            <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="<?= e($type) ?>" autocomplete="<?= e($autocomplete) ?>" maxlength="<?= e($max) ?>" value="<?= e($value) ?>" <?= $optional ? '' : 'required' ?><?= $invalid ?>>
                        <?php endif; ?>
                        <?php if (isset($errors[$key])): ?><p class="field-error" id="error-<?= e($key) ?>"><?= e($errors[$key]) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <div class="field wide">
                    <label for="attachment">File Attachment <small>(Optional)</small></label>
                    <input id="attachment" name="attachment" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" aria-describedby="attachment-help<?= isset($errors['attachment']) ? ' error-attachment' : '' ?>" <?= isset($errors['attachment']) ? 'aria-invalid="true"' : '' ?>>
                    <small id="attachment-help">PDF, JPG, PNG, or WebP. Maximum 5 MB.</small>
                    <?php if (isset($errors['attachment'])): ?><p class="field-error" id="error-attachment"><?= e($errors['attachment']) ?></p><?php endif; ?>
                </div>
                <div class="wide"><button class="button button-primary" type="submit">Submit Inquiry <?php icon('arrow'); ?></button></div>
            </form>
        </div>
    </div>
</section>