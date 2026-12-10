<?php

/**
 * Section: Start page intro (hard-coded).
 * Design: "Intro A – rubrik och text i två kolumner, fakta" in the Bramidan design canvas.
 */

$button_styles = bd_panel_button_styles();

// Design panel options for this section
bd_panel_section('home-intro', __('Intro', 'pigment'), [
    [
        'key' => 'facts',
        'label' => __('Key figures', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '.js-intro-facts',
        'show' => ['on'],
    ],
    [
        'key' => 'box_text',
        'label' => __('Text in the box', 'pigment'),
        'default' => '1',
        'choices' => ['1' => __('One column', 'pigment'), '2' => __('Two columns side by side', 'pigment')],
        'mode' => 'class',
        'target' => '.js-intro-subtext',
        'classes' => ['1' => 'md:grid-cols-1', '2' => 'md:grid-cols-2 md:gap-12'],
    ],
    [
        'key' => 'box_background',
        'label' => __('Box background', 'pigment'),
        'default' => 'surface',
        'choices' => [
            'surface' => __('Beige', 'pigment'),
            'yellow' => __('Light yellow', 'pigment'),
            'dark' => __('Dark blue', 'pigment'),
        ],
        'swatches' => ['surface' => 'background:#f2ede5', 'yellow' => 'background:#fbe8bf', 'dark' => 'background:#28313c'],
        'mode' => 'class',
        'target' => '.js-intro-box',
        'classes' => [
            'surface' => 'bg-surface text-ink',
            'yellow' => 'bg-yellow-25 text-ink',
            'dark' => 'bg-anthracite text-white bd-on-dark',
        ],
    ],
    [
        'key' => 'button',
        'label' => __('Button in the box', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '[data-bd-button="intro"]',
        'show' => ['on'],
    ],
    $button_styles + [
        'key' => 'button_style',
        'label' => __('Button style', 'pigment'),
        'default' => 'primary',
        'mode' => 'class',
        'target' => '[data-bd-button="intro"]',
        'depends' => ['key' => 'button', 'values' => ['on']],
    ],
]);

$facts = [
    ['1975', __('Founded in Denmark', 'pigment')],
    ['50+', __('Countries use our machines', 'pigment')],
    ['90%', __('Up to less waste volume', 'pigment')],
];
?>
<section <?php echo bd_panel_attrs('home-intro'); ?> class="bg-white text-ink" aria-labelledby="home-intro-heading">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-14">

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-20 lg:items-start">
            <div class="lg:flex-[1_1_420px] min-w-0">
                <h2 id="home-intro-heading" class="bd-h2"><?php esc_html_e("We're globally recognized for our balers and compactors", 'pigment'); ?></h2>
            </div>
            <div class="lg:flex-[1.4_1_520px] min-w-0 flex flex-col gap-8">
                <p class="m-0 text-lg leading-[1.65] text-ink-muted">
                    <?php esc_html_e('Since 1975, we at Bramidan have specialized in efficient, future-ready waste handling solutions. With our headquarters and production facilities in Denmark, we combine innovative technology with solid Danish craftsmanship. Our reliable balers and compactors reduce waste volume and add value across industries. With long lifespans, user-friendly operation, and strong return on investment, our machines are the preferred choice in more than 50 countries.', 'pigment'); ?>
                </p>
                <dl class="js-intro-facts m-0 grid grid-cols-3 gap-6 border-t border-border pt-6">
                    <?php foreach ($facts as [$value, $caption]) : ?>
                        <div class="flex flex-col-reverse gap-1.5">
                            <dt class="text-[15px] text-ink-muted"><?php echo esc_html($caption); ?></dt>
                            <dd class="m-0 text-[32px] md:text-[40px] leading-none font-black italic"><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>

        <div class="js-intro-box bg-surface text-ink rounded-lg p-7 md:p-10 flex flex-wrap items-center justify-between gap-x-12 gap-y-6">
            <div class="flex-[1_1_560px] min-w-0 flex flex-col gap-3">
                <h3 class="bd-h3"><?php esc_html_e('Find the right waste solution for your business', 'pigment'); ?></h3>
                <div class="js-intro-subtext grid md:grid-cols-1 gap-3 text-[17px] leading-relaxed">
                    <p class="bd-muted m-0"><?php esc_html_e('For over 50 years, we’ve helped businesses cut their waste volume by up to 90%—while also lowering transport costs and CO₂e emissions.', 'pigment'); ?></p>
                    <p class="bd-muted m-0"><?php esc_html_e('We’ll help you choose the solution that best fits your waste management needs. Explore our range of compacting solutions below.', 'pigment'); ?></p>
                </div>
            </div>
            <a href="#" data-bd-button="intro" class="bd-btn bd-btn--primary px-7">
                <?php esc_html_e('Get advice', 'pigment'); ?>
                <svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
        </div>
    </div>
</section>
