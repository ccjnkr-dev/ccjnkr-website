<section class="section contact-cta motion-section"<?= $page === 'home' ? ' id="home-contact" aria-labelledby="home-contact-heading"' : '' ?>>
    <div class="container split">
        <div><h2<?= $page === 'home' ? ' id="home-contact-heading"' : '' ?>>Tell us what you need</h2><p>Share your requirements so we can discuss the right approach and prepare a quotation.</p></div>
        <a class="button button-cyan" href="<?= e(pageUrl('contact', isset($service, $slug) ? ['type' => $slug] : [])) ?>#inquiry">Request a Quote <?php icon('arrow'); ?></a>
    </div>
</section>
