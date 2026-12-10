<?php

/**
 * Tab panel: Overview (hard-coded, Baler B3).
 * Figma: Tab content 217:4574 (desktop), 217:8786 + pager 217:8841 (mobile).
 *
 * Client feedback 10/12 applied: the key facts replace the image next to the text,
 * and the key-facts row at the bottom of the design is removed.
 */

$icons = get_template_directory_uri() . '/build/images/product/icons/';

$facts = [
    ['icon' => 'waste-volume', 'label' => __('Waste volume', 'pigment'), 'value' => [__('Small', 'pigment')]],
    ['icon' => 'feed-opening', 'label' => __('Feed opening', 'pigment'), 'value' => ['770 × 460 mm']],
    ['icon' => 'bale-size', 'label' => __('Bale size', 'pigment'), 'value' => ['770 × 500 × 600 mm']],
    ['icon' => 'press-force', 'label' => __('Press force', 'pigment'), 'value' => ['3 t']],
    ['icon' => 'bale-weight', 'label' => __('Bale weight', 'pigment'), 'value' => [__('30–50 kg cardboard', 'pigment'), __('40–60 kg plastic foil', 'pigment')]],
];

$benefits = [
    __('Simple and safe to use', 'pigment'),
    __('Small manageable bales', 'pigment'),
    __('Easy installation', 'pigment'),
    __('Small base area (0,67 m2) and low overall height', 'pigment'),
    __('Operates on single phase power supply', 'pigment'),
    __('Safe and controlled opening of the lower door', 'pigment'),
    __('Powder Coating provides durable finish in many colours', 'pigment'),
];
?>
<div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 pt-9 pb-6 lg:pt-[72px] lg:pb-20 grid gap-6 lg:gap-x-14 lg:gap-y-8 lg:grid-cols-2
    [grid-template-areas:'intro'_'facts'_'handle'_'benefits'] lg:[grid-template-areas:'intro_facts'_'handle_facts'_'benefits_benefits']">

    <div class="[grid-area:intro] flex flex-col gap-2.5 lg:gap-3 lg:self-end">
        <p class="bd-eyebrow text-xs lg:hidden"><?php esc_html_e('Overview', 'pigment'); ?></p>
        <h2 class="bd-h2"><?php esc_html_e('Small footprint baler', 'pigment'); ?></h2>
        <p class="m-0 bd-body-text text-ink-muted max-w-[580px]">
            <?php esc_html_e('The B3 combines high compaction with a small base area and low height. It fits where you need it.', 'pigment'); ?>
        </p>
    </div>

    <ul class="[grid-area:facts] m-0 p-0 list-none grid grid-cols-2 lg:grid-cols-3 gap-3 lg:gap-4 lg:self-center">
        <?php foreach ($facts as $i => $fact) : ?>
            <li class="flex flex-col gap-2 lg:gap-5 rounded-lg border border-border p-4 lg:p-5 <?php echo $i === count($facts) - 1 ? 'col-span-2' : ''; ?>">
                <img src="<?php echo esc_url($icons . $fact['icon'] . '.svg'); ?>" alt="" width="28" height="28" class="hidden lg:block size-7">
                <p class="m-0 flex flex-col gap-2 lg:gap-1.5">
                    <span class="text-[13px] lg:text-sm text-ink-muted"><?php echo esc_html($fact['label']); ?></span>
                    <span class="text-base lg:text-lg leading-[1.3] font-bold">
                        <?php echo implode('<br>', array_map('esc_html', $fact['value'])); ?>
                    </span>
                </p>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="[grid-area:handle] flex flex-col gap-2.5 lg:gap-3 lg:self-start">
        <h3 class="bd-h3"><?php esc_html_e('Handle bales easily', 'pigment'); ?></h3>
        <p class="m-0 bd-body-text text-ink-muted max-w-[580px]">
            <?php esc_html_e('You can easily remove the finished bale with the hand cart included.', 'pigment'); ?>
        </p>
    </div>

    <div class="[grid-area:benefits] rounded-lg bg-surface px-5 py-6 lg:p-9 flex flex-col gap-3 lg:gap-5">
        <h3 class="bd-h3"><?php esc_html_e('B3 – Small footprint baler for narrow spaces', 'pigment'); ?></h3>
        <ul class="m-0 p-0 list-none grid gap-3 lg:grid-cols-2 lg:gap-x-10 lg:gap-y-3.5">
            <?php foreach ($benefits as $benefit) : ?>
                <li class="flex items-start gap-2.5 bd-body-text">
                    <img src="<?php echo esc_url($icons . 'check.svg'); ?>" alt="" width="20" height="20" class="size-5 shrink-0 mt-px">
                    <?php echo esc_html($benefit); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php get_template_part('views/components/bramidan/product-pager', '', ['next' => 'operate', 'next_label' => __('How to operate', 'pigment')]); ?>
