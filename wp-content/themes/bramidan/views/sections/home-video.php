<?php

/**
 * Section: Start page text + video, dark (hard-coded).
 * Design: "3b Text + media – video, mörk" in the Bramidan design canvas.
 */

$button_styles = bd_panel_button_styles();
// Dark blue button disappears on the dark background, so it is left out here
unset($button_styles['choices']['dark'], $button_styles['classes']['dark'], $button_styles['swatches']['dark']);

// Design panel options for this section
bd_panel_section('home-video', __('Text + video', 'pigment'), [
    [
        'key' => 'video_position',
        'label' => __('Video position', 'pigment'),
        'default' => 'left',
        'choices' => ['left' => __('Video on the left', 'pigment'), 'right' => __('Video on the right', 'pigment')],
        'mode' => 'class',
        'target' => '.js-video-row',
        'classes' => ['left' => 'lg:flex-row', 'right' => 'lg:flex-row-reverse'],
    ],
    [
        'key' => 'button',
        'label' => __('Button', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '[data-bd-button="video"]',
        'show' => ['on'],
    ],
    $button_styles + [
        'key' => 'button_style',
        'label' => __('Button style', 'pigment'),
        'default' => 'primary',
        'mode' => 'class',
        'target' => '[data-bd-button="video"]',
        'depends' => ['key' => 'button', 'values' => ['on']],
    ],
]);

$image = get_template_directory_uri() . '/build/images/home-certify.jpg';
?>
<section <?php echo bd_panel_attrs('home-video'); ?> class="bd-on-dark bg-anthracite text-white" aria-labelledby="home-video-heading">
    <div class="js-video-row mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col-reverse lg:flex-row gap-10 lg:gap-[72px]">

        <div class="relative min-h-[300px] lg:flex-[1_1_520px] min-w-0 self-stretch rounded-lg overflow-hidden">
            <img src="<?php echo esc_url($image); ?>" alt="<?php esc_attr_e('Woman in warehouse getting certified in operator training on iPad', 'pigment'); ?>" class="absolute inset-0 size-full object-cover" loading="lazy">
            <button type="button" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 grid place-items-center size-24 p-0 border-0 bg-transparent cursor-pointer transition-transform hover:scale-110 focus-visible:outline-2 focus-visible:outline-white rounded-full" aria-label="<?php esc_attr_e('Play video: Bramidan Certify', 'pigment'); ?>">
                <svg width="72" height="72" viewBox="0 0 24 24" fill="#ffffff" stroke="#ffffff" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
            </button>
        </div>

        <div class="lg:flex-[1_1_440px] min-w-0 flex flex-col gap-[18px] lg:justify-center">
            <p class="bd-eyebrow m-0"><?php esc_html_e('Bramidan Certify', 'pigment'); ?></p>
            <h2 id="home-video-heading" class="bd-h2"><?php esc_html_e('New: Online operator training for your balers', 'pigment'); ?></h2>
            <p class="bd-muted m-0 text-lg leading-relaxed"><?php esc_html_e('Bramidan Certify is a new digital solution that makes it easier than ever to manage operator training for balers. Structure, document and keep track of training across sites online – from onboarding new operators to maintaining up-to-date records.', 'pigment'); ?></p>
            <p class="bd-muted m-0 text-lg leading-relaxed"><?php esc_html_e('Get a clear overview of who has been trained, what they have been trained in and when, so you can reduce errors during operation and demonstrate compliance with confidence.', 'pigment'); ?></p>
            <a href="https://www.bramidanusa.com/certify/" data-bd-button="video" class="bd-btn bd-btn--primary px-7 self-start mt-2">
                <?php esc_html_e('Read more', 'pigment'); ?>
                <svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
        </div>
    </div>
</section>
