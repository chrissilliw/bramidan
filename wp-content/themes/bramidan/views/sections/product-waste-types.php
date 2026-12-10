<?php

/**
 * Section: Waste type pop-ups (hard-coded, Baler B3). Opened by the "Suitable for" chips in the hero.
 * Figma: Modal / Cardboard 217:8225 etc. (desktop), Mobile sheet / Cardboard 217:8458 etc. (mobile).
 *
 * One <dialog> per waste type: centred modal on desktop, bottom sheet on mobile.
 * DESIGN-ONLY: the live site has no pop-ups. Body texts are placeholders; chips and tips are the design's copy.
 */

$img = get_template_directory_uri() . '/build/images/product/';

$types = [
    'cardboard' => [
        'title' => __('Cardboard', 'pigment'),
        'before' => 'Wastetype-Cardboard-Pieces-of-cardboard-for-recycling_800x800.webp',
        'after' => 'Wastetype-Cardboard-bale-ready-for-collection_1200x1200-800x800.webp',
        'text' => __('[Text about baling cardboard, to come from Bramidan.]', 'pigment'),
        'chips' => [__('Cardboard boxes', 'pigment'), __('Corrugated board', 'pigment'), __('Cardboard sheets', 'pigment'), __('Paperboard', 'pigment')],
        'tip' => __('Load whole boxes for denser bales. Cardboard and plastic foil go in separate bales.', 'pigment'),
        'more' => __('Read more about cardboard', 'pigment'),
    ],
    'plastic-foil' => [
        'title' => __('Plastic foil', 'pigment'),
        'before' => 'Wastetype-plastic-soft-plastic-800x800-1.webp',
        'after' => 'Wastetype-plastic-soft-plastic-bale-800x800-1.webp',
        'text' => __('[Text about baling plastic foil, to come from Bramidan.]', 'pigment'),
        'chips' => [__('Stretch film', 'pigment'), __('Plastic foil', 'pigment'), __('Soft packaging', 'pigment'), __('Carrier bags', 'pigment')],
        'tip' => __('Keep the foil dry and clean. The purer the bale, the more it is worth.', 'pigment'),
        'more' => __('Read more about plastic foil', 'pigment'),
    ],
    'paper' => [
        'title' => __('Paper', 'pigment'),
        'before' => 'Wastetype-paper-Shredded-paper-and-cardboard-800x800-1.webp',
        'after' => 'Wastetype-paper-Shredded-paper-bales-ready-for-collection-1500x1500-1-800x800.webp',
        'text' => __('[Text about baling paper, to come from Bramidan.]', 'pigment'),
        'chips' => [__('Newspapers and magazines', 'pigment'), __('Catalogues and brochures', 'pigment'), __('Paper bags and sacks', 'pigment'), __('Shredded paper', 'pigment')],
        'tip' => __('Remove plastic and metal first, and load newspapers loose for the best compaction.', 'pigment'),
        'more' => __('Read more about paper', 'pigment'),
    ],
];

$arrow = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.33 8h9.34M8.67 4l4 4-4 4"/></svg>';
?>
<?php foreach ($types as $key => $type) : ?>
    <dialog id="waste-<?php echo esc_attr($key); ?>" aria-labelledby="waste-<?php echo esc_attr($key); ?>-title"
        class="js-waste-dialog p-0 text-ink bg-white backdrop:bg-anthracite/60
            m-0 mt-auto w-full max-w-none max-h-[95dvh] overflow-hidden rounded-t-2xl shadow-[0_-12px_40px_rgba(33,48,61,0.25)]
            lg:m-auto lg:w-[calc(100%-4rem)] lg:max-w-[888px] lg:max-h-[90dvh] lg:rounded-xl lg:shadow-[0_24px_64px_rgba(34,48,61,0.28)] lg:overflow-y-auto
            open:flex flex-col">

        <div class="flex justify-center pt-2 lg:hidden" aria-hidden="true"><span class="h-[5px] w-10 rounded-full bg-anthracite-25"></span></div>

        <!-- Title + close: top of the sheet on mobile, under the images on desktop -->
        <div class="flex items-center justify-between gap-4 px-5 pt-3 lg:order-2 lg:px-8 lg:pt-7">
            <h2 id="waste-<?php echo esc_attr($key); ?>-title" class="bd-h2"><?php echo esc_html($type['title']); ?></h2>
            <button type="button" class="js-dialog-close grid place-items-center size-11 shrink-0 rounded-full bg-white border-[1.5px] border-border cursor-pointer
                lg:absolute lg:z-10 lg:top-6 lg:right-6 lg:border-0 lg:shadow-[0_2px_8px_rgba(34,48,61,0.2)]" aria-label="<?php esc_attr_e('Close', 'pigment'); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <!-- Scrolls on mobile; on desktop its children join the dialog's own layout -->
        <div class="min-h-0 overflow-y-auto lg:contents">
            <ul class="m-0 list-none flex gap-2 overflow-x-auto snap-x snap-mandatory scroll-px-5 px-5 pt-4 [scrollbar-width:none] lg:order-1 lg:overflow-visible lg:px-3 lg:pt-3">
                <?php foreach (['before' => __('Before', 'pigment'), 'after' => __('After', 'pigment')] as $state => $label) : ?>
                    <li class="relative shrink-0 w-[72%] lg:w-auto lg:flex-1 snap-start aspect-[4/3] lg:aspect-auto lg:h-[273px] overflow-hidden rounded-lg">
                        <img src="<?php echo esc_url($img . $type[$state]); ?>" alt="<?php echo esc_attr(sprintf('%s: %s', $label, $type['title'])); ?>" width="800" height="800" loading="lazy" class="size-full object-cover">
                        <span class="absolute left-2 bottom-2 lg:left-3 lg:bottom-3 rounded-full bg-white px-2.5 py-[5px] lg:px-3 lg:py-1.5 text-xs lg:text-[13px] font-bold leading-none shadow-[0_1px_3px_rgba(34,48,61,0.15)]"><?php echo esc_html($label); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="flex flex-col gap-[18px] lg:gap-6 px-5 pt-4 pb-5 lg:order-3 lg:px-8 lg:pt-6 lg:pb-8">
                <div class="flex flex-col gap-1.5">
                    <p class="m-0 bd-body-text text-ink-muted line-clamp-4 lg:line-clamp-none js-waste-text"><?php echo esc_html($type['text']); ?></p>
                    <button type="button" class="js-waste-more hidden self-start items-center gap-1.5 py-2 text-[15px] font-bold underline cursor-pointer lg:hidden" aria-expanded="false">
                        <span class="js-waste-more-label" data-more="<?php esc_attr_e('See more', 'pigment'); ?>" data-less="<?php esc_attr_e('See less', 'pigment'); ?>"><?php esc_html_e('See more', 'pigment'); ?></span>
                        <svg class="transition-transform [[aria-expanded=true]>&]:rotate-180" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3 class="m-0 text-[15px] lg:text-base font-bold"><?php esc_html_e('What you can bale', 'pigment'); ?></h3>
                    <ul class="m-0 p-0 list-none flex flex-wrap gap-2">
                        <?php foreach ($type['chips'] as $chip) : ?>
                            <li class="rounded-full bg-surface px-3 py-[7px] lg:px-3.5 lg:py-2 text-sm font-semibold leading-none"><?php echo esc_html($chip); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <p class="hidden lg:flex m-0 items-start gap-2.5 bd-body-text">
                    <img src="<?php echo esc_url($img . 'icons/tip.svg'); ?>" alt="" width="20" height="20" class="size-5 shrink-0">
                    <span><strong><?php esc_html_e('Tip:', 'pigment'); ?></strong> <?php echo esc_html($type['tip']); ?></span>
                </p>
            </div>
        </div>

        <div class="flex flex-col items-center gap-3 border-t border-border px-5 pt-3 pb-5 lg:order-4 lg:flex-row-reverse lg:justify-between lg:bg-[#fbf9f6] lg:px-8 lg:py-5">
            <a href="#sp-contact-on-product" class="js-dialog-close bd-btn bd-btn--primary w-full lg:w-auto lg:min-h-12"><?php esc_html_e('Ask for a quote', 'pigment'); ?></a>
            <a href="#" class="bd-arrow-link inline-flex items-center gap-1.5 text-[15px] font-bold text-accent-text underline">
                <?php echo esc_html($type['more']); ?><?php echo str_replace('<svg ', '<svg class="bd-btn__arrow" ', $arrow); ?>
            </a>
        </div>
    </dialog>
<?php endforeach; ?>
