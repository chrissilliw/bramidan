<?php

/**
 * Section: Get your machine a BRA-IN (hard-coded, Baler B3).
 * Not in the Figma design: text and image as on the live B3 page (mapping file section 6.3),
 * laid out as on the live page: one column, banner between the intro and the text.
 *
 * The image is the live site's BRA-IN banner, saved in src/images/product/ (1600x500 and 2560x800).
 */

$learn_more = 'https://www.bramidan.com/bra-in-monitoring-system/';
$image_base = get_template_directory_uri() . '/build/images/product/BRA-IN-banner';
$arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
?>
<section id="product-bra-in" class="bd-on-dark bg-anthracite text-white" aria-labelledby="product-bra-in-heading">
    <?php // Stacked like the live page: heading, intro, banner (links to BRA-IN), text, button ?>
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col">
        <h2 id="product-bra-in-heading" class="bd-h2"><?php esc_html_e('Get your machine a BRA-IN', 'pigment'); ?></h2>
        <p class="m-0 mt-4 lg:mt-6 max-w-[1280px] text-lg md:text-xl lg:text-[22px] font-medium leading-snug text-white"><?php esc_html_e('Use your waste data to reduce operating costs and optimise daily workflows.', 'pigment'); ?></p>

        <a href="<?php echo esc_url($learn_more); ?>" class="block mt-6 lg:mt-5 rounded-lg overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white" tabindex="-1" aria-hidden="true">
            <img src="<?php echo esc_url($image_base . '-1600x500.webp'); ?>"
                srcset="<?php echo esc_url($image_base . '-1600x500.webp'); ?> 1600w, <?php echo esc_url($image_base . '-2560x800.webp'); ?> 2560w"
                sizes="(min-width: 1440px) 1312px, 100vw"
                width="1600" height="500" loading="lazy"
                alt="<?php esc_attr_e('BRA-IN on a phone and a tablet, with balers and compactors on a map', 'pigment'); ?>"
                class="block w-full h-auto aspect-[16/5] max-md:aspect-[4/3] object-cover">
        </a>

        <div class="mt-10 lg:mt-12 max-w-[1280px] flex flex-col gap-4 text-base lg:text-lg leading-relaxed text-white">
            <p class="m-0"><?php esc_html_e('BRA-IN is a digital management system designed to make waste data actionable. It provides a clear online overview of the operating status, performance and service requirements of balers and compactors.', 'pigment'); ?></p>
            <p class="m-0"><?php esc_html_e('By combining live machine data, automated notifications and remote service capabilities, BRA-IN helps improve waste collection planning, minimise downtime and reduce operating costs.', 'pigment'); ?></p>
        </div>

        <a href="<?php echo esc_url($learn_more); ?>" class="bd-btn bd-btn--primary px-7 self-start mt-6">
            <?php esc_html_e('Learn more', 'pigment'); ?>
            <?php echo $arrow; ?>
        </a>
    </div>
</section>
