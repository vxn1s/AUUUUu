<?php get_header(); ?>

<main>
    <section class="error-404">
        <div class="container">
            <h1>404 – Stránka nenalezena</h1>
            <p>Omlouváme se, ale stránka, kterou hledáte, neexistuje nebo byla přesunuta.</p>
            <a class="back-home" href="<?php echo home_url(); ?>">← Zpět na hlavní stránku</a>
            <div class="error-image">
                <img src="<?php echo get_template_directory_uri(); ?>/img/404.png" alt="404 Error">
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
