<?php

/**
 * Tab panel: Technical specifications (hard-coded, Baler B3).
 * Figma: Tab content 217:5161 (desktop), 217:9254 + pager 217:12316 (mobile).
 * All values match the live site.
 */

$img = get_template_directory_uri() . '/build/images/product/';

$drawings = [
    ['file' => 'cad/b3-front-view.png', 'w' => 384, 'h' => 544, 'caption' => __('Front view', 'pigment'), 'caption_mobile' => __('Front view', 'pigment'), 'alt' => __('CAD drawing of the B3 baler, front view with dimensions in mm', 'pigment')],
    ['file' => 'cad/b3-top-view.png', 'w' => 559, 'h' => 525, 'caption' => __('Top view', 'pigment'), 'caption_mobile' => __('Top view, door open', 'pigment'), 'alt' => __('CAD drawing of the B3 baler seen from above with the door open, dimensions in mm', 'pigment')],
];

// Two columns on desktop, one list on mobile
$specs = [
    [
        [__('Bale weight, cardboard', 'pigment'), '30–50 kg'],
        [__('Bale weight, plastic foil', 'pigment'), '40–60 kg'],
        [__('Bale size', 'pigment'), '770 × 500 × 600 mm'],
        [__('Press force', 'pigment'), '3 t'],
        [__('Cycle time (average)', 'pigment'), '24 sec'],
        [__('Power supply', 'pigment'), '1×230 V, 50 Hz, 10 A'],
        [__('Motor', 'pigment'), '1.1 kW'],
        [__('Noise', 'pigment'), '60–65 dB'],
        [__('Ties', 'pigment'), __('2, twine', 'pigment')],
    ],
    [
        [__('Dimensions (W × D × H)', 'pigment'), '940 × 715 × 1985 mm'],
        [__('Weight', 'pigment'), '290 kg'],
        [__('Feed opening (W × H)', 'pigment'), '770 × 460 mm'],
        [__('Filling height', 'pigment'), '645 mm'],
        [__('Chamber height', 'pigment'), '1000 mm'],
        [__('Stroke', 'pigment'), '550 mm'],
        [__('Full-bale light', 'pigment'), __('Yes', 'pigment')],
        [__('Bale eject', 'pigment'), __('Manual', 'pigment')],
        [__('Waste volume', 'pigment'), __('Small', 'pigment')],
    ],
];
?>
<div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 pt-9 pb-6 lg:pt-[72px] lg:pb-20 flex flex-col gap-4 lg:gap-8">

    <div class="flex flex-col gap-1.5 lg:mb-4">
        <p class="bd-eyebrow text-xs lg:hidden"><?php esc_html_e('Technical specifications', 'pigment'); ?></p>
        <h2 class="bd-h2"><?php esc_html_e('B3 in numbers', 'pigment'); ?></h2>
    </div>

    <div class="grid gap-4 lg:grid-cols-[384fr_559fr] lg:gap-5">
        <?php foreach ($drawings as $drawing) : ?>
            <figure class="m-0 flex flex-col rounded-lg border border-border bg-surface p-4 lg:p-6">
                <div class="grow grid place-items-center">
                    <img src="<?php echo esc_url($img . $drawing['file']); ?>" alt="<?php echo esc_attr($drawing['alt']); ?>"
                        width="<?php echo (int) $drawing['w']; ?>" height="<?php echo (int) $drawing['h']; ?>" loading="lazy" class="max-h-[260px] lg:max-h-[420px] w-auto mix-blend-multiply">
                </div>
                <figcaption class="mt-4 lg:mt-6 flex justify-between border-b border-border pb-3 text-[13px] font-semibold">
                    <span class="lg:hidden"><?php echo esc_html($drawing['caption_mobile']); ?></span>
                    <span class="hidden lg:inline"><?php echo esc_html($drawing['caption']); ?></span>
                    <span class="font-normal text-ink-muted lg:hidden">mm</span>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>

    <div class="grid lg:grid-cols-2 lg:gap-12 rounded-lg border border-border bg-white px-4 lg:px-8 py-1 lg:py-2">
        <?php foreach ($specs as $c => $column) : ?>
            <dl class="m-0">
                <?php foreach ($column as $r => $row) :
                    // Desktop: no rule under the last row of each column. Mobile: only under the very last row.
                    $last_in_column = $r === count($column) - 1;
                    $last_overall = $last_in_column && $c === count($specs) - 1;
                    ?>
                    <div class="flex justify-between gap-4 py-3 lg:py-3.5 bd-body-text <?php echo $last_overall ? '' : ($last_in_column ? 'border-b border-border lg:border-b-0' : 'border-b border-border'); ?>">
                        <dt class="text-ink-muted"><?php echo esc_html($row[0]); ?></dt>
                        <dd class="m-0 font-bold text-right"><?php echo esc_html($row[1]); ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endforeach; ?>
    </div>

    <a href="https://connect.skypim.com/show?objectid=325166278&amp;template=ORG" class="bd-btn bd-btn--secondary lg:hidden" target="_blank" rel="noopener">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3v8.25M12.75 7.5 9 11.25 5.25 7.5M3.75 15h10.5"/></svg>
        <?php esc_html_e('Download B3 brochure', 'pigment'); ?>
    </a>
</div>

<?php get_template_part('views/components/bramidan/product-pager', '', [
    'prev' => 'safety',
    'prev_label' => __('Safety', 'pigment'),
]); ?>
