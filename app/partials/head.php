<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= isset($admin) ? '#0b1220' : '#e6eeee' ?>">
    <meta name="description" content="CCJNKR IT Solutions builds business websites, online stores and custom systems. We offer computer troubleshooting, hardware upgrades and software setup.">
    <?php if (isset($admin)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <title><?= e($title) ?> | CCJNKR IT Solutions</title>
    <link rel="icon" type="image/png" sizes="160x160" href="<?= e(assetUrl('webpage-logo.png')) ?>">
    <link rel="preload" as="font" type="font/woff2" href="<?= e(site('assets/fonts/inter-400-800.woff2')) ?>" crossorigin>
    <?php if (!isset($admin)): ?><link rel="preload" as="font" type="font/woff2" href="<?= e(site('assets/fonts/barlow-semi-condensed-700.woff2')) ?>" crossorigin><?php endif; ?>
    <link rel="stylesheet" href="<?= e(assetUrl('site.css')) ?>">
    <?php if (isset($admin)): ?><link rel="stylesheet" href="<?= e(assetUrl('admin.css')) ?>"><?php endif; ?>
    <script src="<?= e(assetUrl('site.js')) ?>" defer></script>
</head>
