<?php

/**
 * Section: Product hero (hard-coded, Baler B3).
 * Figma: Breadcrumb 217:4495, Product hero 217:4501 (desktop); 217:8728–217:8738 (mobile).
 *
 * Client feedback 10/12 applied: no key-figure box, colour note kept to two lines,
 * smaller swatches, waste types as light chips that wrap (room for 11+ types).
 *
 * Colour: the first two gallery images follow the chosen colour, as on the live B3 page
 * (images from Bramidan's Skypim, in build/images/product/colours/b3-ral-<number>-<1|2>.webp).
 */

// Design panel: waste types box and chip style
bd_panel_section('product-hero', __('Product hero', 'pigment'), [
    [
        'key' => 'wastebox',
        'label' => __('Waste types: background', 'pigment'),
        'default' => 'box',
        'choices' => ['box' => __('Box with background', 'pigment'), 'plain' => __('No background or padding', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'wastechips',
        'label' => __('Waste types: buttons', 'pigment'),
        'default' => 'buttons',
        'choices' => ['buttons' => __('Buttons', 'pigment'), 'links' => __('Links', 'pigment'), 'pills' => __('Pills, as in the pop-up', 'pigment')],
        'mode' => 'attr',
    ],
    [
        'key' => 'wastecount',
        'label' => __('Waste types: how many', 'pigment'),
        'default' => 'b3',
        'choices' => ['b3' => __('Three (B3)', 'pigment'), 'all' => __('Nine (long list)', 'pigment')],
        'mode' => 'attr',
    ],
]);

$img = get_template_directory_uri() . '/build/images/product/';

// 'colour' => 1|2: the image follows the chosen colour (colours/b3-ral-<number>-<n>.webp)
$gallery = [
    ['file' => 'colours/b3-ral-1007-1.webp', 'colour' => 1, 'w' => 1000, 'h' => 1000, 'alt' => __('Bramidan B3 baler, front view', 'pigment')],
    ['file' => 'colours/b3-ral-1007-2.webp', 'colour' => 2, 'w' => 1000, 'h' => 1000, 'alt' => __('Bramidan B3 baler seen from the side', 'pigment')],
    ['file' => 'VG-B3_Image3.webp', 'w' => 1000, 'h' => 1000, 'alt' => __('Close-up of the B3 control panel with auto lock', 'pigment')],
    ['file' => 'VG-B3_detail-door-hinge.webp', 'w' => 1000, 'h' => 1000, 'alt' => __('Close-up of the B3 door hinge and frame', 'pigment')],
    ['file' => 'VG-B3_detail-anchoring-foot.webp', 'w' => 547, 'h' => 547, 'alt' => __('B3 foot bolted to the floor', 'pigment')],
    ['file' => 'VG-B3_Optimage01_10_GB_BRA-IN.webp', 'w' => 1000, 'h' => 1000, 'alt' => __('BRA-IN app on a phone and tablet, connected to Bramidan balers', 'pigment')],
];

// RAL 1007 is standard; the rest are available at an extra cost
$colours = [
    ['ral' => 'RAL 1007', 'name' => __('Bramidan yellow', 'pigment'), 'hex' => '#f09f1a'],
    ['ral' => 'RAL 3016', 'name' => __('Coral red', 'pigment'), 'hex' => '#a63d2f'],
    ['ral' => 'RAL 5002', 'name' => __('Ultramarine blue', 'pigment'), 'hex' => '#00387b'],
    ['ral' => 'RAL 5017', 'name' => __('Traffic blue', 'pigment'), 'hex' => '#005b8c'],
    ['ral' => 'RAL 5021', 'name' => __('Water blue', 'pigment'), 'hex' => '#007577'],
    ['ral' => 'RAL 6018', 'name' => __('Yellow green', 'pigment'), 'hex' => '#61993b'],
    ['ral' => 'RAL 6032', 'name' => __('Signal green', 'pigment'), 'hex' => '#237f52'],
    ['ral' => 'RAL 7015', 'name' => __('Slate grey', 'pigment'), 'hex' => '#4f5358'],
    ['ral' => 'RAL 7035', 'name' => __('Light grey', 'pigment'), 'hex' => '#c5c7c4'],
    ['ral' => 'RAL 9003', 'name' => __('Signal white', 'pigment'), 'hex' => '#ecece7'],
];

// The first three open a pop-up (product-waste-types.php). 'extra' types show only with
// Design panel → Waste types: how many → Nine, to test a long list; no pop-up or own icon yet.
$waste_types = [
    ['key' => 'cardboard', 'label' => __('Cardboard', 'pigment')],
    ['key' => 'plastic-foil', 'label' => __('Plastic foil', 'pigment')],
    ['key' => 'paper', 'label' => __('Paper', 'pigment')],
    ['key' => 'pet-bottles', 'label' => __('PET bottles', 'pigment'), 'extra' => true],
    ['key' => 'alu-cans', 'label' => __('Alu cans', 'pigment'), 'extra' => true],
    ['key' => 'hard-plastic', 'label' => __('Hard plastic', 'pigment'), 'extra' => true],
    ['key' => 'textile', 'label' => __('Textile', 'pigment'), 'extra' => true],
    ['key' => 'eps', 'label' => __('EPS', 'pigment'), 'extra' => true],
    ['key' => 'tin-cans', 'label' => __('Tin cans', 'pigment'), 'extra' => true],
];

// Chip look shared by the buttons (with pop-up) and the plain chips (extra types).
// Pills: the look of the "What you can bale" chips in the waste type pop-up (no icon, smaller); white on the
// beige waste box, beige when the box has no background.
$chip = 'inline-flex items-center gap-2 min-h-10 rounded-full bg-white px-3.5 py-2 text-sm font-semibold leading-none text-ink
    group-data-[opt-wastebox=plain]/phero:border group-data-[opt-wastebox=plain]/phero:border-border
    group-data-[opt-wastechips=links]/phero:min-h-0 group-data-[opt-wastechips=links]/phero:rounded-none group-data-[opt-wastechips=links]/phero:border-0 group-data-[opt-wastechips=links]/phero:bg-transparent group-data-[opt-wastechips=links]/phero:px-0 group-data-[opt-wastechips=links]/phero:py-1
    group-data-[opt-wastechips=pills]/phero:min-h-0 group-data-[opt-wastechips=pills]/phero:border-0! group-data-[opt-wastechips=pills]/phero:px-3 group-data-[opt-wastechips=pills]/phero:py-[7px] lg:group-data-[opt-wastechips=pills]/phero:px-3.5 lg:group-data-[opt-wastechips=pills]/phero:py-2
    group-data-[opt-wastebox=plain]/phero:group-data-[opt-wastechips=pills]/phero:bg-surface';
$chip_button = 'group/chip cursor-pointer hover:bg-anthracite hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-anthracite js-waste-type
    group-data-[opt-wastechips=links]/phero:underline group-data-[opt-wastechips=links]/phero:underline-offset-4 group-data-[opt-wastechips=links]/phero:decoration-ink/30 group-data-[opt-wastechips=links]/phero:hover:bg-transparent group-data-[opt-wastechips=links]/phero:hover:text-ink group-data-[opt-wastechips=links]/phero:hover:decoration-ink';

$colour_label = static fn($c) => $c['ral'] . ' ' . $c['name'];
$colour_note = __('Bramidan yellow at no extra cost. Other colours can be ordered at an additional cost.', 'pigment');
$brochure_url = 'https://connect.skypim.com/show?objectid=325166278&template=ORG';
$chevron = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>';
$arrow_btn = 'absolute top-1/2 -translate-y-1/2 z-10 grid place-items-center size-9 lg:size-10 rounded-full border border-anthracite/10 bg-white/70 backdrop-blur-sm text-anthracite cursor-pointer hover:bg-white focus-visible:outline-2 focus-visible:outline-anthracite';
?>
<section class="group/phero bg-white text-ink" aria-labelledby="product-title" <?php echo bd_panel_attrs('product-hero'); ?>>
    <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 pt-5">
        <nav aria-label="<?php esc_attr_e('Breadcrumb', 'pigment'); ?>">
            <ol class="m-0 p-0 list-none flex flex-wrap gap-2 text-sm text-ink-muted">
                <li><a href="#" class="hover:text-ink hover:underline"><?php esc_html_e('Products', 'pigment'); ?></a></li>
                <li aria-hidden="true">/</li>
                <li><a href="#" class="hover:text-ink hover:underline"><?php esc_html_e('Vertical balers', 'pigment'); ?></a></li>
                <li aria-hidden="true">/</li>
                <li><span aria-current="page" class="font-semibold text-ink">B3</span></li>
            </ol>
        </nav>
    </div>

    <div class="mx-auto max-w-[1440px] md:px-10 lg:px-16 pt-5 lg:pt-6 pb-8 lg:pb-16 grid gap-y-5 lg:grid-cols-2 lg:grid-rows-[auto_1fr] lg:gap-x-14 lg:gap-y-6
        [grid-template-areas:'header'_'gallery'_'info'] lg:[grid-template-areas:'gallery_header'_'gallery_info']">

        <!-- Title and intro: above the gallery on mobile, right column on desktop -->
        <div class="[grid-area:header] px-5 md:px-0 lg:pt-12 flex flex-col gap-3 lg:gap-6">
            <p class="bd-eyebrow hidden lg:block"><?php esc_html_e('Vertical baler', 'pigment'); ?></p>
            <h1 id="product-title" class="m-0 text-[32px] lg:text-[48px] leading-[1.05] font-extrabold italic tracking-[-0.02em]"><?php esc_html_e('Baler B3', 'pigment'); ?></h1>
            <p class="bd-intro max-w-[580px]">
                <?php esc_html_e('The model B3 is the right choice of baler when you want to combine high compaction with a small footprint and low height. It fits where you need it.', 'pigment'); ?>
            </p>
        </div>

        <!-- Gallery: thumbnails left (desktop), swipeable main image -->
        <div class="[grid-area:gallery] min-w-0 flex flex-col gap-5 js-product-gallery">
            <div class="flex gap-3">
                <div class="relative hidden lg:block w-[88px] shrink-0">
                    <?php // At most five thumbnails in view, together as high as the main image; more scroll, and product.js keeps the current one in view ?>
                    <ul class="absolute inset-0 m-0 p-0 list-none flex flex-col gap-3 overflow-y-auto overscroll-contain [scrollbar-width:none] js-gallery-thumbs">
                        <?php foreach ($gallery as $i => $image) : ?>
                            <li class="shrink-0 h-[calc((100%-3rem)/5)] flex justify-center">
                                <button type="button" class="block h-full aspect-square max-w-full overflow-hidden rounded-md border border-border bg-surface cursor-pointer aria-[current=true]:border-2 aria-[current=true]:border-anthracite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-anthracite js-gallery-thumb"
                                    <?php echo $i === 0 ? 'aria-current="true"' : ''; ?>
                                    aria-label="<?php echo esc_attr(sprintf(__('Show image %1$d of %2$d', 'pigment'), $i + 1, count($gallery))); ?>">
                                    <img src="<?php echo esc_url($img . $image['file']); ?>" alt="" width="88" height="88" loading="lazy" class="size-full <?php echo empty($image['colour']) ? 'object-cover' : 'object-contain p-1 js-colour-image'; ?>" <?php echo empty($image['colour']) ? '' : 'data-colour-image="' . (int) $image['colour'] . '"'; ?>>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="relative min-w-0 grow bg-surface md:rounded-xl overflow-hidden" role="region" aria-roledescription="<?php esc_attr_e('carousel', 'pigment'); ?>" aria-label="<?php esc_attr_e('Product images', 'pigment'); ?>">
                    <ul class="m-0 p-0 list-none flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] js-gallery-track">
                        <?php foreach ($gallery as $i => $image) : ?>
                            <li class="w-full shrink-0 snap-start aspect-square lg:aspect-[524/484]" aria-roledescription="<?php esc_attr_e('slide', 'pigment'); ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('%1$d of %2$d', 'pigment'), $i + 1, count($gallery))); ?>">
                                <img src="<?php echo esc_url($img . $image['file']); ?>" alt="<?php echo esc_attr($image['alt']); ?>"
                                    width="<?php echo (int) $image['w']; ?>" height="<?php echo (int) $image['h']; ?>"
                                    <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
                                    class="size-full <?php echo empty($image['colour']) ? 'object-cover' : 'object-contain js-colour-image'; ?>" <?php echo empty($image['colour']) ? '' : 'data-colour-image="' . (int) $image['colour'] . '"'; ?>>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="#product-noise" class="absolute left-3.5 top-3.5 rounded-sm bg-anthracite px-2.5 py-[7px] text-xs font-bold leading-none text-white no-underline hover:underline"><?php esc_html_e('Only 60–65 dB', 'pigment'); ?></a>
                    <p class="absolute right-3.5 top-3.5 m-0 rounded-full bg-white/90 px-2.5 py-1.5 text-[13px] font-bold leading-none" aria-hidden="true">
                        <span class="js-gallery-index">1</span> / <?php echo count($gallery); ?>
                    </p>

                    <button type="button" class="<?php echo esc_attr($arrow_btn); ?> left-2.5 lg:left-3 js-gallery-prev" aria-label="<?php esc_attr_e('Previous image', 'pigment'); ?>"><?php echo $chevron; ?></button>
                    <button type="button" class="<?php echo esc_attr($arrow_btn); ?> right-2.5 lg:right-3 [&>svg]:rotate-180 js-gallery-next" aria-label="<?php esc_attr_e('Next image', 'pigment'); ?>"><?php echo $chevron; ?></button>

                    <div class="absolute bottom-3 inset-x-0 flex justify-center gap-1.5 lg:hidden" aria-hidden="true">
                        <?php foreach ($gallery as $i => $image) : ?>
                            <span class="h-2 w-2 rounded-full bg-anthracite/30 transition-all data-[active]:w-5 data-[active]:bg-anthracite js-gallery-dot" <?php echo $i === 0 ? 'data-active' : ''; ?>></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Colour (desktop): note, swatches, selected name -->
            <div class="hidden lg:flex flex-col gap-3 ml-[100px] js-colour-picker">
                <p class="m-0 text-[13px] leading-[1.45] text-ink-muted max-w-[440px] line-clamp-2"><?php echo esc_html($colour_note); ?></p>
                <div class="flex flex-wrap items-center gap-[.22rem]" role="radiogroup" aria-label="<?php esc_attr_e('Colour', 'pigment'); ?>">
                    <?php foreach ($colours as $i => $colour) : ?>
                        <button type="button" role="radio" aria-checked="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                            class="grid place-items-center size-8 rounded-full border-2 border-transparent cursor-pointer aria-checked:border-anthracite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-anthracite js-colour"
                            data-colour="<?php echo esc_attr($colour_label($colour)); ?>" data-hex="<?php echo esc_attr($colour['hex']); ?>" data-ral="<?php echo esc_attr(preg_replace('/\D/', '', $colour['ral'])); ?>" aria-label="<?php echo esc_attr($colour_label($colour)); ?>">
                            <span class="size-[26px] rounded-full border border-anthracite/15" style="background:<?php echo esc_attr($colour['hex']); ?>"></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <p class="m-0 text-[15px] font-bold"><?php esc_html_e('Colour:', 'pigment'); ?> <span class="js-colour-name"><?php echo esc_html($colour_label($colours[0])); ?></span></p>
            </div>
        </div>

        <!-- Product info: colour row (mobile), CTAs, waste types -->
        <div class="[grid-area:info] px-5 md:px-0 flex flex-col gap-5 lg:gap-6 lg:justify-between">
            <div class="flex flex-col gap-5 lg:gap-6">
                <button type="button" class="lg:hidden flex items-center gap-3 h-14 w-full px-3.5 rounded-lg border border-border bg-white text-left text-[15px] cursor-pointer js-colour-open" aria-haspopup="dialog">
                    <span class="size-7 shrink-0 rounded-full border border-anthracite/15 js-colour-dot" style="background:<?php echo esc_attr($colours[0]['hex']); ?>"></span>
                    <span class="grow"><strong><?php esc_html_e('Colour:', 'pigment'); ?></strong> <span class="js-colour-name"><?php echo esc_html($colour_label($colours[0])); ?></span></span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </button>

                <div class="flex flex-col lg:flex-row gap-2.5 lg:gap-3">
                    <a href="#sp-contact-on-product" class="bd-btn bd-btn--primary lg:flex-1"><?php esc_html_e('Ask for a quote', 'pigment'); ?></a>
                    <a href="<?php echo esc_url($brochure_url); ?>" class="bd-btn bd-btn--secondary lg:flex-1" target="_blank" rel="noopener">
                        <?php echo bd_icon('download', ['size' => 18]); ?>
                        <?php esc_html_e('Download brochure', 'pigment'); ?>
                    </a>
                </div>
            </div>

            <div class="rounded-lg lg:rounded-xl bg-surface p-5 lg:p-6 group-data-[opt-wastebox=plain]/phero:bg-transparent group-data-[opt-wastebox=plain]/phero:p-0 group-data-[opt-wastebox=plain]/phero:rounded-none">
                <h2 class="m-0 mb-3 text-[15px] font-bold"><?php esc_html_e('Suitable waste types', 'pigment'); ?></h2>
                <ul class="m-0 p-0 list-none flex flex-wrap gap-2 group-data-[opt-wastechips=links]/phero:gap-x-6 group-data-[opt-wastechips=links]/phero:gap-y-2">
                    <?php foreach ($waste_types as $type) : ?>
                        <?php $icon = $img . 'icons/' . (empty($type['extra']) ? $type['key'] : 'waste-type') . '.svg'; ?>
                        <?php if (empty($type['extra'])) : ?>
                            <li>
                                <button type="button" class="<?php echo esc_attr($chip . ' ' . $chip_button); ?>" data-waste="<?php echo esc_attr($type['key']); ?>">
                                    <img src="<?php echo esc_url($icon); ?>" alt="" width="18" height="18" class="size-[18px] group-hover/chip:invert group-data-[opt-wastechips=links]/phero:group-hover/chip:invert-0 group-data-[opt-wastechips=pills]/phero:hidden">
                                    <?php echo esc_html($type['label']); ?>
                                </button>
                            </li>
                        <?php else : ?>
                            <li class="hidden group-data-[opt-wastecount=all]/phero:list-item">
                                <span class="<?php echo esc_attr($chip); ?>">
                                    <img src="<?php echo esc_url($icon); ?>" alt="" width="18" height="18" class="size-[18px] group-data-[opt-wastechips=pills]/phero:hidden">
                                    <?php echo esc_html($type['label']); ?>
                                </span>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Colour sheet (mobile) -->
    <dialog class="lg:hidden m-0 mt-auto w-full max-w-none max-h-[90dvh] rounded-t-2xl bg-white p-0 text-ink shadow-[0_-12px_40px_rgba(33,48,61,0.25)] bd-dialog js-colour-sheet" aria-labelledby="colour-sheet-title">
        <div class="flex justify-center pt-2" aria-hidden="true"><span class="h-[5px] w-10 rounded-full bg-anthracite-25"></span></div>
        <div class="flex items-center justify-between px-5 pt-3">
            <h2 id="colour-sheet-title" class="bd-h2"><?php esc_html_e('Choose colour', 'pigment'); ?></h2>
            <button type="button" class="grid place-items-center size-11 rounded-full border-[1.5px] border-border bg-white cursor-pointer js-colour-close" aria-label="<?php esc_attr_e('Close', 'pigment'); ?>">
                <?php echo bd_icon('close', ['size' => 16]); ?>
            </button>
        </div>
        <p class="m-0 px-5 pt-1 pb-2 text-[13px] leading-[1.45] text-ink-muted"><?php echo esc_html($colour_note); ?></p>
        <div class="px-5 pt-2 pb-6 js-colour-picker">
            <p class="m-0 text-[13px] text-ink-muted"><?php esc_html_e('Selected colour', 'pigment'); ?></p>
            <p class="m-0 mb-4 text-[17px] font-bold js-colour-name"><?php echo esc_html($colour_label($colours[0])); ?></p>
            <div class="grid grid-cols-5 gap-3.5 justify-items-center" role="radiogroup" aria-label="<?php esc_attr_e('Colour', 'pigment'); ?>">
                <?php foreach ($colours as $i => $colour) : ?>
                    <button type="button" role="radio" aria-checked="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        class="group grid place-items-center size-[54px] rounded-full border-2 border-transparent cursor-pointer aria-checked:border-anthracite js-colour"
                        data-colour="<?php echo esc_attr($colour_label($colour)); ?>" data-hex="<?php echo esc_attr($colour['hex']); ?>" data-ral="<?php echo esc_attr(preg_replace('/\D/', '', $colour['ral'])); ?>" aria-label="<?php echo esc_attr($colour_label($colour)); ?>">
                        <span class="grid place-items-center size-[44px] rounded-full border border-anthracite/15" style="background:<?php echo esc_attr($colour['hex']); ?>">
                            <svg class="hidden group-aria-checked:block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="<?php echo $i >= 8 ? '#28313c' : '#fff'; ?>" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="border-t border-border px-5 pt-3 pb-5">
            <button type="button" class="bd-btn bd-btn--dark w-full js-colour-close"><?php esc_html_e('Done', 'pigment'); ?></button>
        </div>
    </dialog>
</section>
