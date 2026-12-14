<section class="page-intro motion-section" aria-labelledby="page-heading">
    <div class="container">
        <div class="intro-toolbar">
            <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= e(pageUrl()) ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($title) ?></span></nav>
            <button class="background-toggle" type="button" hidden>Pause backgrounds</button>
        </div>
        <h1 id="page-heading"><?= e($title) ?></h1><p><?= e($intro) ?></p>
    </div>
</section>
