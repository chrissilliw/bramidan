<?php

/**
 * Component: Mobile menu (below 1024px)
 * Figma: "Bramidan – mega menu concept (prototype)", section Mobile - Mega menu (217:3848):
 * full-screen panel with search, the five main items, each opening its own list with a back bar,
 * and a sticky "Contact sales" button at the bottom.
 *
 * Content: views/components/menu/menu-data.php (same as the desktop mega menu).
 * Script: src/javascripts/global/mobile-menu.js (open/close, drill in/back, Escape, focus).
 * Styles: src/styles/mobile-menu.css (plain CSS, class prefix .bdmm-).
 */

$menus = require __DIR__ . '/menu-data.php';
$href = '#';
$brand = get_template_directory_uri() . '/build/images/brand/';
$chevron_right = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
$chevron_left = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>';
?>
<div id="mobile-menu" class="bdmm js-mobile-menu" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Menu', 'pigment'); ?>" hidden>
    <div class="bdmm-top">
        <?php get_template_part('views/components/common/site-logo', null, ['styles' => 'block h-10 w-auto']); ?>
        <div class="bdmm-top__actions">
            <?php if (bd_market_is('us')) : // Shop (US site only) ?>
                <a href="<?php echo esc_url($href); ?>" class="bdmm-icon" aria-label="<?php esc_attr_e('Shop', 'pigment'); ?>">
                    <img src="<?php echo esc_url($brand . 'icon-cart.svg'); ?>" alt="" width="24" height="18">
                </a>
            <?php endif; ?>
            <span class="bdmm-site">
                <img src="<?php echo esc_url($brand . 'icon-globe.svg'); ?>" alt="" width="16" height="16">
                <?php esc_html_e('GLOBAL', 'pigment'); ?>
            </span>
            <button type="button" class="bdmm-icon js-mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'pigment'); ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <div class="bdmm-content">
        <?php // Level 1: search, main items, small links ?>
        <div class="bdmm-view js-mm-view" data-view="root">
            <form class="bdmm-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="bdmm-search__field">
                    <span class="sr-only"><?php esc_html_e('Search', 'pigment'); ?></span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="search" name="s" placeholder="<?php esc_attr_e('Search products and articles', 'pigment'); ?>" autocomplete="off">
                </label>
            </form>
            <ul class="bdmm-main">
                <?php foreach ($menus as $key => $menu) : ?>
                    <li>
                        <button type="button" class="bdmm-row js-mm-open" data-target="<?php echo esc_attr($key); ?>" aria-controls="bdmm-<?php echo esc_attr($key); ?>" aria-expanded="false">
                            <?php echo esc_html($menu['label']); ?><?php echo $chevron_right; ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
            <ul class="bdmm-small">
                <li><a href="<?php echo esc_url($href); ?>"><?php esc_html_e('Try a baler for free', 'pigment'); ?></a></li>
                <?php if (bd_market_is(['us', 'com'])) : ?>
                    <li><a href="<?php echo esc_url($href); ?>"><?php esc_html_e('Find authorised partner', 'pigment'); ?></a></li>
                <?php endif; ?>
                <li><a href="<?php echo esc_url($href); ?>"><?php esc_html_e('Job & career', 'pigment'); ?></a></li>
            </ul>
        </div>

        <?php // Level 2: one list per main item ?>
        <?php foreach ($menus as $key => $menu) : ?>
            <div class="bdmm-view js-mm-view" data-view="<?php echo esc_attr($key); ?>" id="bdmm-<?php echo esc_attr($key); ?>" hidden>
                <div class="bdmm-back">
                    <button type="button" class="bdmm-icon js-mm-back" aria-label="<?php echo esc_attr(sprintf(__('Back to menu from %s', 'pigment'), $menu['label'])); ?>"><?php echo $chevron_left; ?></button>
                    <p class="bdmm-back__title" tabindex="-1"><?php echo esc_html($menu['label']); ?></p>
                </div>
                <?php foreach ($menu['columns'] as $col) : ?>
                    <p class="bdmm-group"><?php echo esc_html($col['heading']); ?></p>
                    <ul class="bdmm-links">
                        <?php foreach ($col['links'] as [$title]) : ?>
                            <li><a class="bdmm-link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($title); ?></a></li>
                        <?php endforeach; ?>
                        <?php if (!empty($col['more'])) : ?>
                            <li><a class="bdmm-link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($col['more']); ?></a></li>
                        <?php endif; ?>
                    </ul>
                <?php endforeach; ?>
                <?php if (!empty($menu['mobile_more'])) : ?>
                    <a class="bdmm-link bdmm-link--more" href="<?php echo esc_url($href); ?>"><?php echo esc_html($menu['mobile_more']); ?> <span aria-hidden="true">→</span></a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bdmm-foot">
        <a href="<?php echo esc_url($href); ?>" class="bd-btn bd-btn--primary bdmm-foot__btn"><?php esc_html_e('Contact sales', 'pigment'); ?></a>
    </div>
</div>
