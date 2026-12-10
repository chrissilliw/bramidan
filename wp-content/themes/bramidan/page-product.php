<?php

/**
 * Template Name: Product page
 *
 * Product page (Baler B3), hard-coded like the start page. Content comes from
 * docs/bramidan-b3-figma-mapping-updated.md (text as on the live site).
 */

get_header(); ?>

<main id="content" class="grow">
    <?php
    // Breadcrumb, gallery, colour, CTAs, waste types (Figma: Product hero, part 1)
    get_template_part('views/sections/product-hero');

    // Tab row and tab panels: Overview, How to operate, Safety, Technical specifications
    get_template_part('views/sections/product-tabs');

    // Product options: BRA-IN, custom colour, auto lock (shared card grid, no card, square images)
    get_template_part('views/sections/product-options');

    // Get your machine a BRA-IN (not in Figma: live B3 page, mapping file 6.3)
    get_template_part('views/sections/product-bra-in');

    // Our quiet machines (not in Figma: live B3 page, mapping file 6.2). The hero's dB badge links here.
    get_template_part('views/sections/product-noise');

    // FAQ (not in Figma: live B3 page, mapping file 6.4)
    get_template_part('views/sections/product-faq');

    // Contact: team tabs and form. Every "Ask for a quote" links here (#sp-contact-on-product)
    get_template_part('views/sections/product-contact');

    // Waste type pop-ups, opened from the "Suitable for" chips in the hero
    get_template_part('views/sections/product-waste-types');
    ?>
</main>

<?php get_footer(); ?>
