<ul class="founder-list">
    <?php foreach (FOUNDERS as $founder): ?>
        <li><span class="name-initials" aria-hidden="true"><?= e(implode('', array_map(static fn(string $part): string => $part[0], explode(' ', $founder)))) ?></span>
        <span><strong><?= e($founder) ?></strong><small>Founder</small></span></li>
    <?php endforeach; ?>
</ul>
