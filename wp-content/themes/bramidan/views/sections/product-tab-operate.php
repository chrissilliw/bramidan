<?php

/**
 * Tab panel: How to operate (hard-coded, Baler B3).
 * Figma: Tab content 217:4787 (desktop), 217:8936 + pager 217:8973 (mobile).
 *
 * Step texts are from the live site. Intro, step titles and the video card text exist
 * only in the design (DESIGN-ONLY in the mapping). Video URL still to come.
 */

$steps = [
    ['title' => __('Load', 'pigment'), 'text' => __('Load your recyclables into vertical baler.', 'pigment')],
    ['title' => __('Watch the light', 'pigment'), 'text' => __('A full-bale light tells you when the baler is full.', 'pigment')],
    ['title' => __('Tie off and eject', 'pigment'), 'text' => __('Tie off and eject the compacted bale.', 'pigment')],
    ['title' => __('Move and store', 'pigment'), 'text' => __('Remove the bale with a pallet jack for storage until collection.', 'pigment')],
];

$video_url = ''; // YouTube/Vimeo URL for "Balers B3 & B4", to be supplied
?>
<div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 pt-9 pb-6 lg:pt-[72px] lg:pb-20 flex flex-col gap-6 lg:gap-12">

    <div class="flex flex-col gap-2.5 lg:gap-3.5 max-w-[760px]">
        <p class="bd-eyebrow text-xs lg:hidden"><?php esc_html_e('How to operate', 'pigment'); ?></p>
        <h2 class="bd-h2"><?php esc_html_e('Time-saving and easy waste handling', 'pigment'); ?></h2>
        <p class="m-0 bd-body-text text-ink-muted">
            <?php esc_html_e('Four steps from loose cardboard to a finished bale. The B3 runs on a single button press.', 'pigment'); ?>
        </p>
    </div>

    <ol class="m-0 p-0 list-none grid gap-6 md:grid-cols-2 lg:grid-cols-4 lg:gap-4">
        <?php foreach ($steps as $i => $step) : ?>
            <li class="flex lg:flex-col items-start gap-3.5 rounded-lg border border-border bg-white p-4 lg:p-7">
                <span class="grid place-items-center shrink-0 size-8 lg:size-11 rounded-full bg-yellow text-[15px] lg:text-lg font-bold lg:font-extrabold leading-none pt-[0.12em]" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
                <div class="flex flex-col gap-1 lg:gap-3.5">
                    <h3 class="bd-h4">
                        <span class="sr-only"><?php echo esc_html(sprintf(__('Step %d:', 'pigment'), $i + 1)); ?></span>
                        <?php echo esc_html($step['title']); ?>
                    </h3>
                    <p class="m-0 bd-body-text text-ink-muted"><?php echo esc_html($step['text']); ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>

    <div class="flex flex-col lg:flex-row lg:items-center gap-6 lg:gap-8">
        <?php get_template_part('views/components/bramidan/video-player', null, [
            'poster_src' => get_template_directory_uri() . '/build/images/product/video-image-thumbnail.png',
            'url' => $video_url,
            'label' => __('Play video: Balers B3 & B4', 'pigment'),
            'styles' => 'aspect-[790/444] w-full lg:w-[65%] shrink-0',
            'icon_size' => 32,
            'circle' => true,
        ]); ?>
        <div class="flex flex-col gap-2 lg:gap-3.5">
            <h3 class="bd-h3"><?php esc_html_e('See the B3 in use', 'pigment'); ?></h3>
            <p class="m-0 bd-body-text text-ink-muted">
                <?php esc_html_e('A threaded spindle opens the lower hatch in a controlled way, so the finished bale can be removed safely.', 'pigment'); ?>
            </p>
            <a href="#" class="bd-arrow-link self-start text-[15px] font-bold text-accent-text underline lg:no-underline hover:underline">
                <?php esc_html_e('Online operator training with Bramidan Certify', 'pigment'); ?>
                <svg class="bd-btn__arrow inline-block align-[-2px] ml-1" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.33 8h9.34M8.67 4l4 4-4 4"/></svg>
            </a>
        </div>
    </div>
</div>

<?php get_template_part('views/components/bramidan/product-pager', '', [
    'prev' => 'overview',
    'prev_label' => __('Overview', 'pigment'),
    'next' => 'safety',
    'next_label' => __('Safety', 'pigment'),
]); ?>
