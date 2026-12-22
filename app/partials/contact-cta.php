<section class="section contact-cta motion-section"<?= $page === 'home' ? ' id="home-contact" aria-labelledby="home-contact-heading"' : '' ?>>
    <div class="container split">
        <div><h2<?= $page === 'home' ? ' id="home-contact-heading"' : '' ?>>Tell us what you need</h2><p>Describe your website project or computer problem so we can prepare a quote.</p></div>
        <a class="button button-cyan" href="<?= e(pageUrl('contact', isset($service, $slug) ? ['type' => $slug] : [])) ?>#inquiry">Request a Quote <?php icon('arrow'); ?></a>
    </div>
</section>
