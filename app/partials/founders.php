<ul class="founder-list<?= isset($founderListClass) ? ' ' . e($founderListClass) : '' ?>">
    <?php foreach ($founderProfiles ?? FOUNDERS as $founder => $profile): ?>
        <?php
        $linkedinUrl = $profile['linkedin'] ?? null;
        $photo = $profile['photo'] ?? null;
        $hasPhoto = $photo !== null && is_file(dirname(__DIR__, 2) . '/public/assets/' . $photo);
        ?>
        <li>
            <?php if ($hasPhoto): ?>
                <img class="founder-photo" src="<?= e(assetUrl($photo)) ?>" width="56" height="56" alt="" loading="lazy" decoding="async">
            <?php else: ?>
                <span class="name-initials" aria-hidden="true"><?= e(implode('', array_map(static fn(string $part): string => $part[0], explode(' ', $founder)))) ?></span>
            <?php endif; ?>
            <span>
                <strong>
                    <?php if ($linkedinUrl): ?>
                        <a class="founder-link" href="<?= e($linkedinUrl) ?>" aria-label="<?= e($founder) ?> on LinkedIn"><?= e($founder) ?> <?php icon('external'); ?></a>
                    <?php else: ?>
                        <?= e($founder) ?>
                    <?php endif; ?>
                </strong>
                <small><?= e($profile['role']) ?></small>
            </span>
        </li>
    <?php endforeach; ?>
</ul>
