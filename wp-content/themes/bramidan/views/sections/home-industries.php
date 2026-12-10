<?php

/**
 * Section: Start page industries as a focus carousel (hard-coded content).
 * The active card (or three cards) sits in the centre, full size and opaque; the others are smaller and faded.
 * Card states and the enter animation: .bd-focus-* in src/styles/custom-components.css
 * Loops endlessly, plays automatically (pause button below), round arrows at the sides.
 * JS: src/javascripts/global/focus-carousel.js
 */

bd_panel_section('home-industries', __('Industries carousel', 'pigment'), [
    [
        'key' => 'focus',
        'label' => __('Cards in focus', 'pigment'),
        'default' => '1',
        'choices' => ['1' => __('One card in the centre', 'pigment'), '3' => __('Three cards in the centre', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'textbg',
        'label' => __('Card text background', 'pigment'),
        'default' => 'solid',
        'choices' => [
            'solid' => __('Solid white', 'pigment'),
            'glass' => __('Semi-transparent', 'pigment'),
            'none' => __('Transparent', 'pigment'),
        ],
        'mode' => 'attr',
    ],
    [
        'key' => 'cardalign',
        'label' => __('Card text alignment', 'pigment'),
        'default' => 'center',
        'choices' => ['center' => __('Centred', 'pigment'), 'left' => __('Left', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'headalign',
        'label' => __('Heading and intro alignment', 'pigment'),
        'default' => 'center',
        'choices' => ['center' => __('Centred', 'pigment'), 'left' => __('Left', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'image_ratio',
        'label' => __('Image format', 'pigment'),
        'default' => '4-3',
        'choices' => ['4-3' => __('Landscape 4:3', 'pigment'), '1-1' => __('Square', 'pigment'), '4-5' => __('Portrait 4:5', 'pigment')],
        'mode' => 'class',
        'target' => '.js-industry-image',
        'classes' => ['4-3' => 'aspect-[4/3]', '1-1' => 'aspect-square', '4-5' => 'aspect-[4/5]'],
    ],
    [
        'key' => 'intro',
        'label' => __('Intro text under the heading', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-industries-intro',
        'show' => ['on'],
    ],
    [
        'key' => 'autoplay',
        'label' => __('Autoplay', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('On', 'pigment'), 'off' => __('Off', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'background',
        'label' => __('Section background', 'pigment'),
        'default' => 'yellow',
        'choices' => ['yellow' => __('Light yellow', 'pigment'), 'surface' => __('Beige', 'pigment'), 'white' => __('White', 'pigment')],
        'swatches' => ['yellow' => 'background:#fbe8bf', 'surface' => 'background:#f2ede5', 'white' => 'background:#fff'],
        'mode' => 'class',
        'classes' => ['yellow' => 'bg-yellow-25', 'surface' => 'bg-surface', 'white' => 'bg-white'],
    ],
]);

$img = get_template_directory_uri() . '/build/images/industries/';
// Three photos are not in the theme yet and load from bramidanusa.com
$remote = 'https://www.bramidanusa.com/wp-content/uploads/2025/03/';

$industries = [
    [
        'title' => __('Retail', 'pigment'),
        'text' => __('Explore optimized waste handling in the retail sector, with balers that integrate seamlessly into your grocery or retail workflow.', 'pigment'),
        'image' => $img . 'retail.jpg',
        'alt' => __('Woman shopping for vegetables in a supermarket', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/retail/',
        'link' => __('Explore retail', 'pigment'),
    ],
    [
        'title' => __('Manufacturing & Distribution', 'pigment'),
        'text' => __('Elevate efficiency in manufacturing and distribution with our advanced waste management technology and intelligence systems.', 'pigment'),
        'image' => $img . 'manufacturing.jpg',
        'alt' => __('Smiling warehouse worker carrying a cardboard box', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/manufacturing-and-distribution/',
        'link' => __('Explore manufacturing & distribution', 'pigment'),
    ],
    [
        'title' => __('Hotels & Restaurants', 'pigment'),
        'text' => __('Revolutionize waste practices in hospitality with waste management and reduction solutions for cardboard and other waste types.', 'pigment'),
        'image' => $img . 'hospitality.jpg',
        'alt' => __('Chefs preparing dishes in a restaurant kitchen', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/hospitality/',
        'link' => __('Explore hotels & restaurants', 'pigment'),
    ],
    [
        'title' => __('Public Sector', 'pigment'),
        'text' => __('Uncover tailored solutions designed to elevate efficiency, reduce costs, and support ESG goals across the public sector.', 'pigment'),
        'image' => $remote . 'Industry-Public-School-800x600.webp',
        'alt' => __('School building', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/public/',
        'link' => __('Explore the public sector', 'pigment'),
    ],
    [
        'title' => __('Small & Medium-Sized Business', 'pigment'),
        'text' => __('Unlock efficient waste management tailored for small to medium businesses. Explore cost-effective solutions that integrate seamlessly.', 'pigment'),
        'image' => $remote . 'Industry-Small-Medium-Businesses-800x533.webp',
        'alt' => __('Man smiling while working in a wood manufacturing facility', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/small-and-medium-business/',
        'link' => __('Explore small & medium-sized business', 'pigment'),
    ],
    [
        'title' => __('Waste Management & Recycling', 'pigment'),
        'text' => __('Advanced recycling and waste management solutions to revolutionize disposal and environmental impact for all sectors.', 'pigment'),
        'image' => $remote . 'Industry-Wastehandler-800x582.webp',
        'alt' => __('Three workers in high-visibility vests in front of stacks of cardboard bales', 'pigment'),
        'url' => 'https://www.bramidanusa.com/industries/waste-management-and-recyclers/',
        'link' => __('Explore waste management & recycling', 'pigment'),
    ],
];

$arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$round_button = 'js-focus-{dir} absolute top-[38%] -translate-y-1/2 z-10 grid place-items-center size-12 md:size-14 rounded-full bg-white text-anthracite shadow-[0_4px_16px_rgba(40,49,60,.15)] border-0 cursor-pointer transition-transform hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-anthracite';
?>
<section <?php echo bd_panel_attrs('home-industries'); ?> data-opt-focus="1" data-opt-textbg="solid" data-opt-cardalign="center" data-opt-headalign="center" data-opt-autoplay="on"
    class="group/focus bg-yellow-25 text-ink overflow-hidden" aria-labelledby="home-industries-heading">
    <div class="js-focus-carousel mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-10 lg:gap-12" aria-roledescription="carousel">

        <div class="max-w-[760px] flex flex-col gap-3.5 group-data-[opt-headalign=center]/focus:mx-auto group-data-[opt-headalign=center]/focus:text-center group-data-[opt-headalign=center]/focus:items-center">
            <h2 id="home-industries-heading" class="bd-h2"><?php esc_html_e('Find waste compaction equipment for your industry', 'pigment'); ?></h2>
            <p class="js-industries-intro bd-muted m-0 text-lg leading-relaxed"><?php esc_html_e('As every industry and business faces unique challenges, we manufacture equipment that simplifies your waste handling and can contribute to positively impact your operational performance and ESG goals. See the list of selected industries below.', 'pigment'); ?></p>
        </div>

        <div class="relative">
            <div class="js-focus-viewport overflow-hidden mx-[calc(50%-50vw)]">
                <ul class="m-0 p-0 list-none flex items-center">
                    <?php foreach ($industries as $i => $industry) : ?>
                        <li class="js-focus-slide group/slide flex-[0_0_80%] sm:flex-[0_0_380px] lg:flex-[0_0_400px] min-w-0 px-2"
                            role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(sprintf(__('%1$d of %2$d', 'pigment'), $i + 1, count($industries))); ?>">
                            <article class="bd-focus-card flex flex-col overflow-hidden rounded-lg border border-anthracite/15">
                                <img src="<?php echo esc_url($industry['image']); ?>" alt="<?php echo esc_attr($industry['alt']); ?>" loading="lazy"
                                    class="js-industry-image block w-full aspect-[4/3] object-cover">
                                <div class="bd-focus-body grow flex flex-col gap-2.5 p-6
                                    group-data-[opt-textbg=solid]/focus:bg-white group-data-[opt-textbg=glass]/focus:bg-white/50 group-data-[opt-textbg=glass]/focus:backdrop-blur-sm
                                    group-data-[opt-cardalign=center]/focus:items-center group-data-[opt-cardalign=center]/focus:text-center">
                                    <h3 class="bd-card-title"><?php echo esc_html($industry['title']); ?></h3>
                                    <p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo esc_html($industry['text']); ?></p>
                                    <!-- Link only on the card(s) in focus (visually and for keyboard/screen readers) -->
                                    <a href="<?php echo esc_url($industry['url']); ?>" class="js-focus-link bd-focus-link bd-btn bd-btn--tertiary mt-1"><?php echo esc_html($industry['link']); ?><?php echo $arrow; ?></a>
                                </div>
                            </article>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <button type="button" class="<?php echo str_replace('{dir}', 'prev', $round_button); ?> left-0 md:-left-2" aria-label="<?php esc_attr_e('Previous industry', 'pigment'); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"></path></svg>
            </button>
            <button type="button" class="<?php echo str_replace('{dir}', 'next', $round_button); ?> right-0 md:-right-2" aria-label="<?php esc_attr_e('Next industry', 'pigment'); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 6l6 6-6 6"></path></svg>
            </button>
        </div>

        <!-- Pause / play for the autoplay (hidden when autoplay is off in the design panel) -->
        <div class="flex justify-center group-data-[opt-autoplay=off]/focus:hidden">
            <button type="button" class="js-focus-toggle grid place-items-center size-10 rounded-full bg-white/70 text-anthracite border-0 cursor-pointer hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-anthracite"
                aria-label="<?php esc_attr_e('Pause carousel', 'pigment'); ?>" data-label-pause="<?php esc_attr_e('Pause carousel', 'pigment'); ?>" data-label-play="<?php esc_attr_e('Play carousel', 'pigment'); ?>">
                <svg class="js-focus-icon-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                <svg class="js-focus-icon-play hidden" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.5.9l12-7.5a1 1 0 0 0 0-1.8l-12-7.5A1 1 0 0 0 7 4.5z"/></svg>
            </button>
        </div>
    </div>
</section>
