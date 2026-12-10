<?php

/**
 * Tab panel: Safety (hard-coded, Baler B3).
 * Figma: Tab content 217:4954 (desktop), 217:9071 + pager 217:9156 (mobile).
 *
 * Heading and intro are from the live site (the duplicate heading in the desktop design is
 * left out). Certificate cards and built-in safety features exist only in the design
 * (DESIGN-ONLY in the mapping); the first certificate is still a placeholder.
 */

$img = get_template_directory_uri() . '/build/images/product/';

$certificates = [
    [
        'logo' => 'certificates/certificate.svg', 'w' => 104, 'h' => 65,
        'title' => __('[Certificate name]', 'pigment'),
        'text' => __('[Short description of what this mark certifies and which markets it applies to.]', 'pigment'),
    ],
    [
        'logo' => 'certificates/ce-marking.svg', 'w' => 84, 'h' => 65,
        'title' => __('CE marking', 'pigment'),
        'text' => __('The B3 carries the CE mark. With it, Bramidan declares that the machine meets the health and safety requirements of EU machinery legislation and can be sold and used throughout the EEA.', 'pigment'),
    ],
    [
        'logo' => 'certificates/en-16500.png', 'w' => 66, 'h' => 65,
        'title' => __('EN 16500 safety standard', 'pigment'),
        'text' => __('The European safety standard for vertical balers that compress waste and recyclables. It covers safe design, guarding and controls, such as door interlocks and controlled bale removal. The B3 is built to meet it.', 'pigment'),
    ],
];

$features = [
    ['title' => __('Tamper-resistant door switch', 'pigment'), 'text' => __('The baler only runs when the filling door is securely closed.', 'pigment')],
    ['title' => __('Backup control', 'pigment'), 'text' => __('If the door switch fails, the control unit blocks operation until the fault is fixed.', 'pigment')],
    ['title' => __('Controlled door opening', 'pigment'), 'text' => __('A robust spindle moderates how fast the lower door opens.', 'pigment')],
    ['title' => __('Low noise', 'pigment'), 'text' => __('At 60–65 dB, the B3 is quiet enough to stand where people work.', 'pigment')],
];

$video_url = ''; // YouTube/Vimeo URL, to be supplied
?>
<div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 pt-9 pb-6 lg:pt-[72px] lg:pb-20 flex flex-col gap-6 lg:gap-12">

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 lg:gap-14">
        <div class="flex flex-col gap-2.5 lg:gap-3 lg:max-w-[422px]">
            <p class="bd-eyebrow text-xs lg:hidden"><?php esc_html_e('Safety', 'pigment'); ?></p>
            <h2 class="bd-h2"><?php esc_html_e('The B3 baler is safe and easy to operate:', 'pigment'); ?></h2>
            <p class="m-0 bd-body-text text-ink-muted">
                <?php esc_html_e('Our equipment has the highest level of safety – don’t settle with less!', 'pigment'); ?>
            </p>
        </div>
        <?php get_template_part('views/components/bramidan/video-player', null, [
            'poster_src' => $img . 'video-image-thumbnail2.png',
            'url' => $video_url,
            'label' => __('Play video: B3 safety', 'pigment'),
            'styles' => 'hidden lg:block aspect-[706/397] w-[58%] shrink-0',
            'icon_size' => 32,
            'circle' => true,
        ]); ?>
    </div>

    <div class="flex flex-col gap-2.5 lg:gap-0">
        <h3 class="bd-h3 lg:sr-only"><?php esc_html_e('Certifications and standards', 'pigment'); ?></h3>
        <ul class="m-0 p-0 list-none grid gap-2.5 lg:grid-cols-3 lg:gap-4">
            <?php foreach ($certificates as $cert) : ?>
                <li class="flex flex-col items-start gap-2.5 lg:gap-[15px] rounded-lg border border-border bg-white p-[18px] lg:p-[30px]">
                    <img src="<?php echo esc_url($img . $cert['logo']); ?>" alt="" width="<?php echo (int) $cert['w']; ?>" height="<?php echo (int) $cert['h']; ?>" loading="lazy" class="h-11 lg:h-[65px] w-auto">
                    <h4 class="bd-h4"><?php echo esc_html($cert['title']); ?></h4>
                    <p class="m-0 bd-body-text text-ink-muted"><?php echo esc_html($cert['text']); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Built-in safety features: mobile only in the design -->
    <div class="lg:hidden flex flex-col gap-3.5">
        <h3 class="bd-h3"><?php esc_html_e('Built-in safety features', 'pigment'); ?></h3>
        <ul class="m-0 p-0 list-none flex flex-col gap-3.5">
            <?php foreach ($features as $feature) : ?>
                <li class="flex items-start gap-2.5">
                    <img src="<?php echo esc_url($img . 'icons/check.svg'); ?>" alt="" width="20" height="20" class="size-5 shrink-0">
                    <div class="flex flex-col gap-0.5">
                        <h4 class="bd-h4"><?php echo esc_html($feature['title']); ?></h4>
                        <p class="m-0 bd-body-text text-ink-muted"><?php echo esc_html($feature['text']); ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="bd-on-dark flex flex-col lg:flex-row lg:items-center gap-2 lg:gap-8 rounded-lg bg-anthracite text-white px-5 py-[22px] lg:p-9">
        <span class="hidden lg:grid place-items-center size-16 shrink-0 rounded-full bg-yellow" aria-hidden="true">
            <img src="<?php echo esc_url($img . 'icons/shield.svg'); ?>" alt="" width="29" height="29">
        </span>
        <div class="flex flex-col gap-2 grow">
            <h3 class="bd-h3"><?php esc_html_e('Who can operate the B3?', 'pigment'); ?></h3>
            <p class="m-0 bd-body-text text-anthracite-25 max-w-[700px]">
                <?php esc_html_e('Anyone can operate the balers after a short instruction. You must be 18 or older to empty balers larger than the B3.', 'pigment'); ?>
            </p>
        </div>
        <a href="https://www.bramidan.com/safety-standards/" class="hidden lg:inline-flex bd-btn bg-surface border-surface text-anthracite hover:bg-white hover:border-white shrink-0"><?php esc_html_e('Read about safety standards', 'pigment'); ?></a>
    </div>
</div>

<?php get_template_part('views/components/bramidan/product-pager', '', [
    'prev' => 'operate',
    'prev_label' => __('How to operate', 'pigment'),
    'next' => 'specifications',
    'next_label' => __('Specifications', 'pigment'),
]); ?>
