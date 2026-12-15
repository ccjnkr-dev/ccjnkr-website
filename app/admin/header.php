<?php require dirname(__DIR__) . '/partials/head.php'; ?>
<body class="admin-body <?= $admin ? 'admin-authenticated' : 'admin-guest' ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="admin-header">
    <div class="admin-bar">
        <div class="admin-brand">
            <a class="brand" href="<?= e($admin ? adminUrl() : pageUrl()) ?>"><img src="<?= e(assetUrl('brand-mark.png')) ?>" width="576" height="216" alt="CCJNKR IT Solutions"></a>
            <span>Administration</span>
        </div>
        <a class="admin-public-link" href="<?= e(pageUrl()) ?>">View Website <?php icon('external'); ?></a>
    </div>
</header>
<div class="admin-shell <?= $admin ? 'signed-in' : 'signed-out' ?>">
<?php if ($admin): ?>
    <aside class="admin-sidebar">
        <nav class="admin-nav" aria-label="Administration">
            <?php foreach (['dashboard' => ['Overview', 'dashboard'], 'inquiries' => ['Inquiries', 'inbox'], 'projects' => ['Portfolio', 'web'], 'services' => ['Services', 'sliders']] as $route => [$label, $navIcon]): ?>
                <a href="<?= e(adminUrl($route)) ?>" <?= $view === $route || ($view === 'project' && $route === 'projects') || ($view === 'inquiry' && $route === 'inquiries') ? 'aria-current="page"' : '' ?>><?php icon($navIcon); ?><span><?= e($label) ?></span></a>
            <?php endforeach; ?>
            <form method="post" action="<?= e(adminUrl('logout')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <button class="admin-signout" type="submit"><?php icon('logout'); ?> Sign Out</button>
            </form>
        </nav>
    </aside>
<?php endif; ?>
<main id="main" class="admin-main">
    <div class="admin-page-heading">
        <?php if (!$admin): ?><span class="admin-login-icon"><?php icon('lock'); ?></span><?php endif; ?>
        <h1><?= e($title) ?></h1>
    </div>
    <?php if ($success): ?><p class="notice success" role="status"><?= e($success) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
