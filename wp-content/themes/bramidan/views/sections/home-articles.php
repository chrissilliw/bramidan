<?php

/**
 * Section: Start page latest news & articles as a slider carousel (hard-coded content).
 * Same slider as the industries carousel used to be: progress bar with arrows, Embla via src/javascripts/global/carousel.js.
 */

bd_panel_section('home-articles', __('Articles carousel', 'pigment'), [
    [
        'key' => 'image_ratio',
        'label' => __('Image format', 'pigment'),
        'default' => '4-3',
        'choices' => ['4-3' => __('Landscape 4:3', 'pigment'), '1-1' => __('Square', 'pigment'), '4-5' => __('Portrait 4:5', 'pigment')],
        'mode' => 'class',
        'target' => '.js-article-image',
        'classes' => ['4-3' => 'aspect-[4/3]', '1-1' => 'aspect-square', '4-5' => 'aspect-[4/5]'],
    ],
    [
        'key' => 'labels',
        'label' => __('Label above the title', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-article-label',
        'show' => ['on'],
    ],
    [
        'key' => 'card_links',
        'label' => __('Link on each card', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-article-link',
        'show' => ['on'],
    ],
    [
        'key' => 'intro',
        'label' => __('Intro text under the heading', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-articles-intro',
        'show' => ['on'],
    ],
    [
        'key' => 'all_link',
        'label' => __('"All articles" link', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-articles-all',
        'show' => ['on'],
    ],
    [
        'key' => 'progress',
        'label' => __('Progress bar', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-carousel-progress-track',
        'show' => ['on'],
    ],
    [
        'key' => 'background',
        'label' => __('Section background', 'pigment'),
        'default' => 'white',
        'choices' => ['white' => __('White', 'pigment'), 'surface' => __('Beige', 'pigment'), 'yellow' => __('Light yellow', 'pigment')],
        'swatches' => ['white' => 'background:#fff', 'surface' => 'background:#f2ede5', 'yellow' => 'background:#fbe8bf'],
        'mode' => 'class',
        'classes' => ['white' => 'bg-white', 'surface' => 'bg-surface', 'yellow' => 'bg-yellow-25'],
    ],
]);

// Photos are not in the theme yet and load from bramidanusa.com
$remote = 'https://www.bramidanusa.com/wp-content/uploads/2025/03/';

$cards = [
    [
        'image' => $remote . 'article-28-restaurant-800x534.webp',
        'alt' => __('Two chefs cooking in a restaurant kitchen', 'pigment'),
        'label' => __('Hotels & restaurants', 'pigment'),
        'title' => __('Culinary cleanup: Balers for the food service industry', 'pigment'),
        'text' => __('Learn how to streamline your restaurant’s recycling needs with the right equipment, designed for the Food Industry.', 'pigment'),
        'link' => __('Read about balers for food service', 'pigment'),
        'url' => 'https://www.bramidanusa.com/articles/balers-in-the-gastronomy-sector-how-to-meet-waste-handling-challenges/',
    ],
    [
        'image' => $remote . 'VG-B30W_WebCaro07_70_US_No7-BramidanUSA-B6030-baler-with-plastic-bale-in-front-1500x1500-1-800x800.webp',
        'alt' => __('B6030 baler with a plastic bale in front', 'pigment'),
        'label' => __('Plastic', 'pigment'),
        'title' => __('Efficient plastic disposal: A shrink wrap baler solution', 'pigment'),
        'text' => __('Boost your operational efficiency and transform your plastic film waste into a profitable resource with our B or X-Series baler solutions.', 'pigment'),
        'link' => __('Read about shrink wrap balers', 'pigment'),
        'url' => 'https://www.bramidanusa.com/articles/get-rid-of-excess-plastic-film-with-a-shrink-wrap-baler/',
    ],
    [
        'image' => $remote . 'article-53-supermarket-800x800.webp',
        'alt' => __('Supermarket employee moving stacked crates on a hand truck', 'pigment'),
        'label' => __('Retail', 'pigment'),
        'title' => __('Why retail stores need a baler', 'pigment'),
        'text' => __('Retail spaces face unique waste challenges. Our compact balers are designed to handle cardboard, paper, and more with ease.', 'pigment'),
        'link' => __('Read why retail stores need a baler', 'pigment'),
        'url' => 'https://www.bramidanusa.com/articles/reduce-waste-volume-in-retail-stores/',
    ],
    [
        'image' => $remote . '04article-teaser-pic-metal-waste-800x800.webp',
        'alt' => __('Metal drums ready for recycling', 'pigment'),
        'label' => __('Waste types', 'pigment'),
        'title' => __('“Can I bale that?”: Unusual waste our machines handle', 'pigment'),
        'text' => __('Beyond cardboard and plastic, here are four unique materials perfectly suited for our balers.', 'pigment'),
        'link' => __('Read about unusual waste types', 'pigment'),
        'url' => 'https://www.bramidanusa.com/articles/4-unusual-types-of-waste/',
    ],
];

$arrow = '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$arrow_button = 'grid place-items-center size-[52px] rounded-md border-[1.5px] border-anthracite bg-transparent text-anthracite cursor-pointer transition-colors hover:bg-anthracite hover:text-white disabled:border-anthracite/15 disabled:text-anthracite/15 disabled:bg-transparent disabled:cursor-default focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-anthracite';
?>
<section <?php echo bd_panel_attrs('home-articles'); ?> class="bg-white text-ink overflow-hidden" aria-labelledby="home-articles-heading">
    <div data-auto-height="false" class="js-carousel mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-10">

        <div class="flex flex-wrap gap-4 lg:gap-12 items-end justify-between">
            <div class="max-w-[720px] flex flex-col gap-3.5">
                <h2 id="home-articles-heading" class="bd-h2"><?php esc_html_e('The latest news & articles', 'pigment'); ?></h2>
                <p class="js-articles-intro bd-muted m-0 text-lg leading-relaxed"><?php esc_html_e('Stay informed with the latest news from Bramidan.', 'pigment'); ?></p>
            </div>
            <a href="https://www.bramidanusa.com/articles/" class="js-articles-all bd-btn bd-btn--tertiary"><?php esc_html_e('All articles', 'pigment'); ?><?php echo $arrow; ?></a>
        </div>

        <!-- The viewport runs to the right edge of the window, so the next card peeks in. The last card's right margin
             (window width minus track width) makes the carousel stop with that card at the content edge. -->
        <div class="js-carousel-viewport overflow-hidden mr-[calc(50%-50vw)]">
            <ul class="m-0 p-0 list-none flex gap-6 items-start">
                <?php foreach ($cards as $card) : ?>
                    <li class="flex-[0_0_78%] sm:flex-[0_0_320px] lg:flex-[0_0_360px] min-w-0 last:mr-[calc(100vw-100%)]">
                        <a href="<?php echo esc_url($card['url']); ?>" class="bd-arrow-link group/article flex flex-col gap-3 text-ink no-underline">
                            <span class="block overflow-hidden rounded-lg mb-1">
                                <img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['alt']); ?>" loading="lazy"
                                    class="js-article-image block w-full aspect-[4/3] object-cover transition-transform duration-300 ease-out group-hover/article:scale-[1.03] motion-reduce:transition-none">
                            </span>
                            <p class="js-article-label bd-eyebrow m-0"><?php echo esc_html($card['label']); ?></p>
                            <h3 class="bd-card-title underline decoration-transparent decoration-[1.5px] underline-offset-[5px] transition-colors group-hover/article:decoration-current"><?php echo esc_html($card['title']); ?></h3>
                            <p class="m-0 text-base leading-relaxed text-ink-muted"><?php echo esc_html($card['text']); ?></p>
                            <span class="js-article-link bd-btn bd-btn--tertiary self-start"><?php echo esc_html($card['link']); ?><?php echo $arrow; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Progress bar with the navigation arrows to its right -->
        <div class="flex items-center gap-6 md:gap-8">
            <div class="js-carousel-progress-track relative h-1 flex-1 rounded-sm bg-anthracite/15" aria-hidden="true">
                <div class="js-carousel-progress absolute inset-y-0 left-0 w-0 rounded-sm bg-anthracite"></div>
            </div>
            <div class="ml-auto flex flex-none gap-3">
                <button type="button" class="js-carousel-button-prev <?php echo $arrow_button; ?>" aria-label="<?php esc_attr_e('Previous articles', 'pigment'); ?>" disabled>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"></path></svg>
                </button>
                <button type="button" class="js-carousel-button-next <?php echo $arrow_button; ?>" aria-label="<?php esc_attr_e('Next articles', 'pigment'); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </button>
            </div>
        </div>
    </div>
</section>
