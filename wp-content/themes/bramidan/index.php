<?php get_header(); ?>

<main id="content" class="grow">
    <?php
    // All pages are built from the ACF page builder (Bramidan blocks).
    $flexible_blocks = function_exists('get_field') ? get_field('page_builder_fc_layout') : [];

    if ($flexible_blocks) {
        get_template_part('views/blocks/flexible-blocks', '', [
            'flexible_blocks' => $flexible_blocks,
        ]);
    } elseif (have_posts()) {
        while (have_posts()) {
            the_post(); ?>
            <section class="container py-20 max-w-3xl">
                <h1 class="bd-h2 mb-6"><?php the_title(); ?></h1>
                <div class="prose max-w-none"><?php the_content(); ?></div>
            </section>
    <?php }
    }
    ?>
</main>

<?php get_footer(); ?>
