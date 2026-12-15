<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B1220">
    <meta name="description" content="CCJNKR IT Solutions provides website development and computer and IT support for small businesses and individuals.">
    <?php if (isset($admin)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <title><?= e($title) ?> | CCJNKR IT Solutions</title>
    <link rel="icon" type="image/png" sizes="96x96" href="<?= e(assetUrl('brand-icon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;650;700;750;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(assetUrl('site.css')) ?>">
    <?php if (isset($admin)): ?><link rel="stylesheet" href="<?= e(assetUrl('admin.css')) ?>"><?php endif; ?>
    <script src="<?= e(assetUrl('site.js')) ?>" defer></script>
</head>
