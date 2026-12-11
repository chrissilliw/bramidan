<?php

/**
 * Component: Design switch (start page only)
 * Tabs at the very top of the page to compare designs:
 *   Experimental – this theme's start page
 *   Light Refresh – the client's current page with only the Experimental hero and the design system's
 *                   headings and spacing (internal key: new-original)
 *   Original     – a static copy of https://www.bramidanusa.com/ (start page only), original/bramidanusa-home.html
 *                  served at /?bd-original=1 by app/Utilities/design-switch.php,
 *                  shown in a sandboxed iframe: no scripts, links and forms do nothing.
 * Same visibility rule as the design panel. Logic: src/javascripts/global/design-switch.js
 */
if (!is_front_page()) {
    return;
}
if (wp_get_environment_type() === 'production' && !current_user_can('edit_posts')) {
    return;
}
// Served by app/Utilities/design-switch.php; the version busts any cached redirect from earlier attempts
$sources = [
    'original' => add_query_arg(['bd-original' => 1, 'v' => 2], home_url('/')),
    'new-original' => add_query_arg(['bd-original' => 'new', 'v' => 1], home_url('/')),
];
// The Experimental tab was hidden while the design was presented to the client (Dec 2026). Set to false to
// hide it again: the page then opens on Light Refresh.
$show_experimental = true;
$tab = 'js-design-switch-tab relative h-8 px-4 rounded-md border-0 text-sm font-bold cursor-pointer transition-colors bg-transparent text-white/75 hover:text-white aria-selected:bg-white aria-selected:text-anthracite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow';
?>
<div class="bd-design-switch js-design-switch fixed inset-x-0 top-0 z-[10001] h-11 bg-[#1d242d] text-white flex items-center justify-center gap-4 px-4 shadow-[0_1px_0_rgba(255,255,255,.08)]">
    <span class="hidden sm:inline text-xs uppercase tracking-[.08em] text-white/60"><?php esc_html_e('Start page design', 'pigment'); ?></span>
    <div class="flex gap-1 p-1 rounded-lg bg-white/10" role="tablist" aria-label="<?php esc_attr_e('Start page design', 'pigment'); ?>">
        <?php if ($show_experimental) : ?>
            <button type="button" role="tab" id="bd-tab-experimental" class="<?php echo $tab; ?>" data-design="experimental" aria-selected="true" aria-controls="page-wrapper"><?php esc_html_e('Experimental', 'pigment'); ?></button>
        <?php endif; ?>
        <button type="button" role="tab" id="bd-tab-new-original" class="<?php echo $tab; ?>" data-design="new-original" data-src="<?php echo esc_url($sources['new-original']); ?>" aria-selected="false" aria-controls="bd-original-frame" tabindex="-1"><?php esc_html_e('Light Refresh', 'pigment'); ?></button>
        <button type="button" role="tab" id="bd-tab-original" class="<?php echo $tab; ?>" data-design="original" data-src="<?php echo esc_url($sources['original']); ?>" aria-selected="false" aria-controls="bd-original-frame" tabindex="-1"><?php esc_html_e('Original', 'pigment'); ?></button>
    </div>
</div>
<div class="bd-design-switch-spacer h-11" aria-hidden="true"></div>
<iframe id="bd-original-frame" class="js-design-original fixed inset-x-0 bottom-0 top-11 z-[10000] w-full h-[calc(100vh-2.75rem)] border-0 bg-white"
    title="<?php esc_attr_e('Start page design for comparison', 'pigment'); ?>" role="tabpanel"
    sandbox="allow-same-origin" hidden></iframe>
<!-- Video pop-up for the Light Refresh frame: the frame can't run a video player (no scripts), so a play button
     with data-bd-video there opens the video here (src/javascripts/global/original-video.js). -->
<dialog class="js-original-video bd-dialog bd-dialog--modal-lg p-0 bg-anthracite text-white
    m-0 mt-auto w-full max-w-none overflow-hidden rounded-t-2xl
    lg:m-auto lg:w-[calc(100%-4rem)] lg:max-w-[1100px] lg:rounded-xl lg:shadow-[0_24px_64px_rgba(34,48,61,0.28)]"
    aria-label="<?php esc_attr_e('Video', 'pigment'); ?>">
    <div class="flex justify-end p-2">
        <button type="button" class="js-dialog-close grid place-items-center size-11 rounded-full bg-white text-anthracite border-0 cursor-pointer" aria-label="<?php esc_attr_e('Close', 'pigment'); ?>">
            <?php echo bd_icon('close', ['size' => 16]); ?>
        </button>
    </div>
    <div class="js-original-video-player relative aspect-video bg-black"></div>
</dialog>
