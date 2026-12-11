<?php

/**
 * Section: Start page hero (hard-coded).
 * Designs: "1d Hero – delad med bild" and "1g Hero – delad med fyra bilder" in the Bramidan design canvas,
 * switchable in the design panel (one image or four square images), plus the decorative squares on or off.
 * Media in the design panel: the image(s), a video (poster + play) or the HubSpot form from the contact section
 * at the bottom of the page (same component and preview, submits nothing). Light Refresh has its own copy.
 */

$img = get_template_directory_uri() . '/build/images/';
$hero_image = $img . 'home-hero.jpg';
$quad_images = [
    ['src' => $img . 'home-hero.jpg', 'pos' => 'object-[62%_50%]', 'alt' => __('Operator beside yellow Bramidan balers in the factory', 'pigment')],
    ['src' => $img . 'cards/vertical-balers.jpg', 'pos' => 'object-center', 'alt' => __('Bramidan X6030 vertical baler with cardboard bales', 'pigment')],
    ['src' => $img . 'cards/horizontal-balers.jpg', 'pos' => 'object-center', 'alt' => __('Blue Bramidan horizontal baler in a warehouse', 'pigment')],
    ['src' => $img . 'cards/compactors.jpg', 'pos' => 'object-center', 'alt' => __('Bramidan compactor outside a building', 'pigment')],
];
$button_styles = bd_panel_button_styles();

// Design panel options for this section
bd_panel_section('home-hero', __('Hero', 'pigment'), [
    [
        // Sets data-opt-media on the section; Light Refresh's hero copy (original/bramidanusa-new-original.html) reads it too
        'key' => 'media',
        'label' => __('Media', 'pigment'),
        'default' => 'image',
        'choices' => ['image' => __('Image', 'pigment'), 'video' => __('Video', 'pigment'), 'form' => __('HubSpot form', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'images',
        'label' => __('Images', 'pigment'),
        'default' => 'one',
        'choices' => ['one' => __('One image', 'pigment'), 'four' => __('Four square images', 'pigment')],
        'mode' => 'variant',
        'target' => '[data-variant]',
        'depends' => ['key' => 'media', 'values' => ['image']],
    ],
    [
        'key' => 'squares',
        'label' => __('Square element between text and image', 'pigment'),
        'default' => 'show',
        'choices' => ['show' => __('Show', 'pigment'), 'hide' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-hero-squares',
        'show' => ['show'],
    ],
    [
        'key' => 'ctas',
        'label' => __('Number of buttons', 'pigment'),
        'default' => '1',
        'choices' => ['1' => __('One button', 'pigment'), '2' => __('Two buttons side by side', 'pigment')],
        'mode' => 'show',
        'target' => '[data-bd-button="2"]',
        'show' => ['2'],
    ],
    $button_styles + [
        'key' => 'button_1',
        'label' => __('Button 1 style', 'pigment'),
        'default' => 'primary',
        'mode' => 'class',
        'target' => '[data-bd-button="1"]',
    ],
    $button_styles + [
        'key' => 'button_2',
        'label' => __('Button 2 style', 'pigment'),
        'default' => 'secondary',
        'mode' => 'class',
        'target' => '[data-bd-button="2"]',
        'depends' => ['key' => 'ctas', 'values' => ['2']],
    ],
]);
?>
<section <?php echo bd_panel_attrs('home-hero'); ?> class="group/hero bg-hero text-ink" aria-labelledby="home-hero-heading">
    <div class="mx-auto max-w-[1440px] px-5 py-14 md:px-10 lg:px-16 lg:py-20 flex flex-col lg:flex-row gap-12 lg:gap-16 lg:items-center lg:justify-between">

        <div class="relative flex flex-col gap-6 lg:flex-[1_1_520px] lg:max-w-[680px] min-w-0">
            <span aria-hidden="true" class="js-hero-squares pointer-events-none absolute hidden md:block w-[112px] h-[112px] -top-[70px] right-0 lg:right-auto lg:left-[564px] max-xl:group-data-[opt-media=form]/hero:left-auto max-xl:group-data-[opt-media=form]/hero:right-0">
                <span class="absolute top-0 left-0 w-[78px] h-[78px] bg-hero-squares"></span>
                <span class="absolute top-[78px] left-[78px] w-[34px] h-[34px] bg-hero-squares"></span>
            </span>

            <p class="relative m-0 text-sm font-bold tracking-[0.06em] uppercase text-accent-text">
                <?php esc_html_e('Efficient solutions for a cleaner future', 'pigment'); ?>
            </p>

            <h1 id="home-hero-heading" class="relative bd-h1 xl:whitespace-nowrap">
                <?php esc_html_e('Efficient waste', 'pigment'); ?><br>
                <?php esc_html_e('handling solutions', 'pigment'); ?>
            </h1>

            <p class="relative bd-intro max-w-[560px]">
                <?php esc_html_e('Our balers and compactors are equipped with cutting-edge technology, designed for ease of use and maximum efficiency.', 'pigment'); ?>
            </p>

            <?php $arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>'; ?>
            <div class="js-hero-ctas relative flex flex-wrap items-center gap-3 mt-2">
                <a href="#" data-bd-button="1" class="bd-btn bd-btn--primary min-h-14 px-7 text-lg gap-3">
                    <?php esc_html_e('Find your solution', 'pigment'); ?><?php echo $arrow; ?>
                </a>
                <a href="#" data-bd-button="2" class="bd-btn bd-btn--secondary min-h-14 px-7 text-lg gap-3" hidden>
                    <?php esc_html_e('Contact sales', 'pigment'); ?><?php echo $arrow; ?>
                </a>
            </div>
        </div>

        <img data-variant="one"
            src="<?php echo esc_url($hero_image); ?>"
            alt="<?php esc_attr_e('Operator at work beside a row of yellow Bramidan balers in the factory', 'pigment'); ?>"
            width="592" height="558"
            fetchpriority="high"
            class="block w-full lg:w-[592px] lg:flex-[0_1_592px] min-w-0 aspect-[4/3] lg:aspect-auto lg:h-[558px] object-cover object-[62%_50%] rounded-lg group-data-[opt-media=video]/hero:hidden group-data-[opt-media=form]/hero:hidden">

        <?php // 1g: four images in 1:1 format, two by two ?>
        <ul data-variant="four" class="m-0 p-0 list-none grid grid-cols-2 gap-3 md:gap-6 w-full lg:w-[592px] lg:flex-[0_1_592px] min-w-0 group-data-[opt-media=video]/hero:hidden group-data-[opt-media=form]/hero:hidden" hidden>
            <?php foreach ($quad_images as $image) : ?>
                <li><img src="<?php echo esc_url($image['src']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" width="284" height="284" loading="lazy" class="block w-full aspect-square object-cover <?php echo esc_attr($image['pos']); ?> rounded-lg"></li>
            <?php endforeach; ?>
        </ul>

        <?php // Media: video. Placeholder film (BRA-IN) until the client sends a hero video ?>
        <div class="hidden group-data-[opt-media=video]/hero:block w-full lg:w-[592px] lg:flex-[0_1_592px] min-w-0">
            <?php get_template_part('views/components/bramidan/video-player', null, [
                'poster_src' => $hero_image,
                'url' => 'https://www.youtube.com/watch?v=B-dbGHHhVqE',
                'label' => __('Play video: What is BRA-IN?', 'pigment'),
                'styles' => 'aspect-[5/4]',
                'circle' => true,
            ]); ?>
        </div>

        <?php
        // Media: the contact section's HubSpot form (same component and preview, submits nothing) in the dark blue card.
        // As wide as the contact form at every width: that one shares its row with text (flex 520px + 440px, 72px gap).
        ?>
        <div class="hidden group-data-[opt-media=form]/hero:block w-full lg:flex-[0_0_calc((100%-72px-960px)/2+440px)] min-w-0">
            <?php get_template_part('views/components/bramidan/hubspot-form', null, [
                'heading' => __('Tell us what you need', 'pigment'),
            ]); ?>
        </div>
    </div>
</section>
