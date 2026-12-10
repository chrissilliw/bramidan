<?php get_header(); ?>

<main id="content" class="grow">
    <?php
    // Start page hero (hard-coded, design 1d)
    get_template_part('views/sections/home-hero');

    // Intro: heading and text in two columns, key figures (design Intro A)
    get_template_part('views/sections/home-intro');

    // Card grid: product categories (design 4a Kortgrid). All card grids use views/components/bramidan/card-grid.php
    get_template_part('views/sections/home-cards');

    // Text + video, dark (design 3b)
    get_template_part('views/sections/home-video');

    // Why Bramidan: text + image (design 3a)
    get_template_part('views/sections/home-why');

    // Industries carousel (design 4b)
    get_template_part('views/sections/home-industries');

    // About Bramidan: key figures with icons (design 11)
    get_template_part('views/sections/home-facts');

    // About cards: card grid whose cards are content, not links (design 4a)
    get_template_part('views/sections/home-about-cards');

    // Customer cases: card grid (design 4a)
    get_template_part('views/sections/home-customers');

    // Latest news & articles: card grid with four columns (design 4a)
    get_template_part('views/sections/home-articles');

    // Contact: team and HubSpot form (design 5)
    get_template_part('views/sections/home-contact');

    // Any page builder blocks added to the start page in wp-admin come after the hero
    $flexible_blocks = function_exists('get_field') ? get_field('page_builder_fc_layout') : [];
    if ($flexible_blocks) {
        get_template_part('views/blocks/flexible-blocks', '', [
            'flexible_blocks' => $flexible_blocks,
        ]);
    }
    ?>
</main>

<?php get_footer(); ?>
