<?php

/**
 * Section: Start page "Why Bramidan?" text + image (hard-coded).
 * Design: "3a Text + media – bild" in the Bramidan design canvas.
 */

// Design panel options for this section
bd_panel_section('home-why', __('Text + image', 'pigment'), [
    [
        'key' => 'imagelayout',
        'label' => __('Image size', 'pigment'),
        'default' => 'bleed',
        'choices' => [
            'bleed' => __('Fills the whole side, edge to edge', 'pigment'),
            'contained' => __('Inside the content width, rounded', 'pigment'),
        ],
        'mode' => 'attr',
    ],
    [
        'key' => 'imagepos',
        'label' => __('Image position', 'pigment'),
        'default' => 'right',
        'choices' => ['right' => __('Image on the right', 'pigment'), 'left' => __('Image on the left', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'background',
        'label' => __('Section background', 'pigment'),
        'default' => 'surface',
        'choices' => ['surface' => __('Beige', 'pigment'), 'white' => __('White', 'pigment')],
        'swatches' => ['surface' => 'background:#f2ede5', 'white' => 'background:#fff'],
        'mode' => 'class',
        'classes' => ['surface' => 'bg-surface', 'white' => 'bg-white'],
    ],
    [
        'key' => 'button',
        'label' => __('Button', 'pigment'),
        'default' => 'on',
        'choices' => ['on' => __('Show', 'pigment'), 'off' => __('Hide', 'pigment')],
        'mode' => 'show',
        'target' => '[data-bd-button="why"]',
        'show' => ['on'],
    ],
    bd_panel_button_styles() + [
        'key' => 'button_style',
        'label' => __('Button style', 'pigment'),
        'default' => 'secondary',
        'mode' => 'class',
        'target' => '[data-bd-button="why"]',
        'depends' => ['key' => 'button', 'values' => ['on']],
    ],
]);

$image = get_template_directory_uri() . '/build/images/home-why.webp';
$link = 'text-anthracite underline decoration-1 underline-offset-[3px] hover:text-accent-text';
?>
<section <?php echo bd_panel_attrs('home-why'); ?> data-opt-imagelayout="bleed" data-opt-imagepos="right"
    class="group/why relative bg-surface text-ink" aria-labelledby="home-why-heading">
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 py-16 lg:py-24 flex flex-col gap-10 lg:flex-row lg:gap-[72px] lg:group-data-[opt-imagepos=left]/why:flex-row-reverse">

        <div class="min-w-0 flex flex-col gap-[18px] lg:justify-center lg:flex-[1_1_480px]
            lg:group-data-[opt-imagelayout=bleed]/why:flex-none lg:group-data-[opt-imagelayout=bleed]/why:w-1/2
            lg:group-data-[opt-imagelayout=bleed]/why:group-data-[opt-imagepos=right]/why:pr-16
            lg:group-data-[opt-imagelayout=bleed]/why:group-data-[opt-imagepos=left]/why:pl-16">
            <p class="bd-eyebrow m-0"><?php esc_html_e('Experience the Difference', 'pigment'); ?></p>
            <h2 id="home-why-heading" class="bd-h2"><?php esc_html_e('Why Bramidan?', 'pigment'); ?></h2>
            <p class="bd-muted m-0 text-lg leading-relaxed">
                <?php printf(
                    /* translators: %s: link to safety standards */
                    esc_html__('At Bramidan, our commitment to excellence is reflected in the outstanding quality of our balers, backed by exceptional %s and reliable operational performance.', 'pigment'),
                    '<a class="' . $link . '" href="https://www.bramidanusa.com/safety-standards/">' . esc_html__('safety standards', 'pigment') . '</a>'
                ); ?>
            </p>
            <p class="bd-muted m-0 text-lg leading-relaxed">
                <?php printf(
                    /* translators: 1: link to service, 2: link to BRA-IN */
                    esc_html__('Alongside our unmatched %1$s, we deliver smarter waste handling solutions with a strong focus on environmental responsibility. Our machines handle a wide range of waste types, reduce collection frequency, and boost resource efficiency. With our innovative %2$s software, you can access valuable data directly from your phone or computer — optimizing your waste handling while saving time, space, and money.', 'pigment'),
                    '<a class="' . $link . '" href="https://www.bramidanusa.com/service-support/nationwide-service-and-support/">' . esc_html__('service', 'pigment') . '</a>',
                    '<a class="' . $link . '" href="https://www.bramidanusa.com/bra-in-monitoring-system/">BRA-IN</a>'
                ); ?>
            </p>
            <p class="bd-muted m-0 text-lg leading-relaxed">
                <?php printf(
                    /* translators: %s: link to financing */
                    esc_html__('Our high-quality balers and compactors are built for long-term performance you can count on. We take pride in our customer service and support you every step of the way—from installation to ongoing maintenance. We also offer %s tailored to fit your budget.', 'pigment'),
                    '<a class="' . $link . '" href="https://www.bramidanusa.com/financing-and-rental-options/">' . esc_html__('financing solutions', 'pigment') . '</a>'
                ); ?>
            </p>
            <a href="#" data-bd-button="why" class="bd-btn bd-btn--secondary px-7 self-start mt-2">
                <?php esc_html_e('Read more about us', 'pigment'); ?>
                <svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
        </div>

        <div class="relative min-w-0 min-h-[320px] self-stretch overflow-hidden rounded-lg lg:flex-[1_1_520px]
            lg:group-data-[opt-imagelayout=bleed]/why:absolute lg:group-data-[opt-imagelayout=bleed]/why:inset-y-0 lg:group-data-[opt-imagelayout=bleed]/why:w-1/2 lg:group-data-[opt-imagelayout=bleed]/why:rounded-none
            lg:group-data-[opt-imagelayout=bleed]/why:group-data-[opt-imagepos=right]/why:right-0
            lg:group-data-[opt-imagelayout=bleed]/why:group-data-[opt-imagepos=left]/why:left-0">
            <img src="<?php echo esc_url($image); ?>" alt="<?php esc_attr_e('Man filling a Bramidan B50 XL baler with cardboard in a warehouse', 'pigment'); ?>"
                width="800" height="581" loading="lazy" class="absolute inset-0 size-full object-cover object-[45%_50%]">
        </div>
    </div>
</section>
