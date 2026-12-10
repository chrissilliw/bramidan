<?php

/**
 * Section: Product tabs (hard-coded, Baler B3).
 * Figma: Tabs 217:4565 (desktop), 217:8776 (mobile). Uses the shared .js-tabs script.
 * Tab content (parts 2–5 of the mapping) is added to the panels below.
 */

$tabs = [
    'overview' => __('Overview', 'pigment'),
    'operate' => __('How to operate', 'pigment'),
    'safety' => __('Safety', 'pigment'),
    'specifications' => __('Technical specifications', 'pigment'),
];
?>
<section class="bg-white text-ink js-tabs" aria-label="<?php esc_attr_e('Product details', 'pigment'); ?>">
    <?php
    // Tab row. When the tabs don't fit (mobile), arrow buttons appear at the edges so it's clear there are
    // more tabs: src/javascripts/global/tab-scroller.js shows them only when there is more to scroll to.
    $arrow_btn = 'absolute top-1/2 -translate-y-1/2 z-10 grid place-items-center size-11 rounded-full border border-border bg-white text-ink shadow-[0_2px_10px_rgba(40,49,60,0.14)] cursor-pointer hover:border-anthracite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-anthracite';
    $fade = 'pointer-events-none absolute inset-y-0 z-[5] w-20 from-white from-45% to-transparent';
    ?>
    <div class="relative border-y border-border js-tab-scroller">
        <span class="<?php echo esc_attr($fade); ?> left-0 bg-gradient-to-r js-tab-fade-prev" hidden></span>
        <button type="button" class="<?php echo esc_attr($arrow_btn); ?> left-3 js-tab-prev" aria-label="<?php esc_attr_e('Previous tabs', 'pigment'); ?>" tabindex="-1" hidden>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
        </button>
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 lg:px-16 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden scroll-smooth js-tab-scroll">
            <div class="flex gap-7 lg:gap-10 w-max" role="tablist">
                <?php $i = 0;
                foreach ($tabs as $key => $label) : ?>
                    <button type="button" role="tab" id="product-tab-<?php echo esc_attr($key); ?>" aria-controls="product-panel-<?php echo esc_attr($key); ?>"
                        aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        class="shrink-0 border-b-[3px] border-transparent pt-[18px] pb-[15px] lg:pt-[22px] lg:pb-[19px] text-[15px] lg:text-[17px] font-semibold leading-none whitespace-nowrap text-ink-muted cursor-pointer hover:text-ink aria-selected:border-yellow aria-selected:font-bold aria-selected:text-ink focus-visible:outline-2 focus-visible:outline-anthracite js-tab">
                        <?php echo esc_html($label); ?>
                    </button>
                <?php $i++;
                endforeach; ?>
            </div>
        </div>
        <span class="<?php echo esc_attr($fade); ?> right-0 bg-gradient-to-l js-tab-fade-next" hidden></span>
        <button type="button" class="<?php echo esc_attr($arrow_btn); ?> right-3 js-tab-next" aria-label="<?php esc_attr_e('More tabs', 'pigment'); ?>" tabindex="-1" hidden>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
        </button>
    </div>

    <?php $i = 0;
    foreach ($tabs as $key => $label) : ?>
        <div id="product-panel-<?php echo esc_attr($key); ?>" role="tabpanel" aria-labelledby="product-tab-<?php echo esc_attr($key); ?>" tabindex="0"
            class="js-tab-panel" <?php echo $i === 0 ? '' : 'hidden'; ?>>
            <?php
            // Panel content per tab: views/sections/product-tab-<key>.php (added part by part)
            get_template_part('views/sections/product-tab-' . $key);
            ?>
        </div>
    <?php $i++;
    endforeach; ?>
</section>
