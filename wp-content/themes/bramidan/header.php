<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
    <link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri()); ?>/build/images/favicon/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri()); ?>/build/images/favicon/favicon-16x16.png" sizes="16x16" />
</head>

<body <?php body_class('js-page-body group/page-body'); ?>>
    <noscript>You need to enable JavaScript to run this site properly.</noscript>
    <?php
    // Experimental / Original tabs at the top of the start page (local and staging only)
    get_template_part('views/components/design-switch');

    // SVG icons
    get_template_part('views/components/common/site-icons');
    ?>
    <a class="skip-to-content left-0 top-0 bg-anthracite text-white focus:outline-white focus-visible:outline-white active:outline-white" href="#content">Skip to content</a>
    <div id="page-wrapper" class="w-full flex flex-col min-h-screen overflow-hidden">
        <header id="page-header" class="relative z-[9999]">
            <div class="bg-anthracite text-white text-[13px]">
                <div class="container h-10 flex items-center justify-between gap-4">
                    <?php
                    // Per-site links: bd_site_market() (app/Utilities/bramidan.php) says which Bramidan site this is
                    ?>
                    <div class="flex gap-6 min-w-0 overflow-hidden whitespace-nowrap">
                        <a href="#" class="text-white/90 hover:text-white"><?php esc_html_e('Try a baler for free', 'pigment'); ?></a>
                        <?php if (bd_market_is(['us', 'com'])) : ?>
                            <a href="#" class="hidden sm:inline text-white/90 hover:text-white"><?php esc_html_e('Find authorised partner', 'pigment'); ?></a>
                        <?php endif; ?>
                        <a href="#" class="hidden sm:inline text-white/90 hover:text-white"><?php esc_html_e('Job & career', 'pigment'); ?></a>
                    </div>
                    <div class="flex items-center gap-5">
                        <?php
                        // Search (desktop only: on mobile it is inside the open menu). Bramidan icon "Icon-search-2"
                        // (src/images/Bramidan Icons/), drawn inline so it takes the text colour. Clicking it opens the
                        // field to the left (CSS only: .bd-search--topbar in src/styles/custom-components.css).
                        ?>
                        <form class="bd-search bd-search--topbar max-lg:hidden" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                            <label class="bd-search__field">
                                <span class="sr-only"><?php esc_html_e('Search', 'pigment'); ?></span>
                                <svg class="bd-search__icon" width="16" height="16" viewBox="0 0 35.59 36.02" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m26.66,23.74l7.24,7.24c.92.92.92,2.42,0,3.34-.46.46-1.07.69-1.67.69s-1.21-.23-1.67-.69l-7.16-7.16"/><circle cx="15" cy="15" r="14"/></svg>
                                <input class="bd-search__input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('What do you want to search?', 'pigment'); ?>" autocomplete="off">
                            </label>
                        </form>
                        <span class="hidden sm:inline text-white/90"><?php esc_html_e('Group · GLOBAL', 'pigment'); ?></span>
                    </div>
                </div>
            </div>
            <?php // Yellow header (Figma: mega menu concept, "header" version 3). All-grey logo: the yellow square in the colour logo would vanish on yellow ?>
            <nav class="bd-header-yellow bg-yellow relative" aria-label="<?php esc_attr_e('Main', 'pigment'); ?>">
                <div class="container flex items-center gap-8 lg:gap-10 min-h-[76px]">
                    <?php get_template_part('views/components/common/site-logo', null, ['styles' => 'block h-11 lg:h-[54px] w-auto', 'file' => 'bramidan-logo-tagline-grey.svg']); ?>
                    <?php
                    // Desktop mega menu (design: "Bramidan mega menu concept"); the WordPress-menu version is
                    // views/components/menu/desktop-menu.php
                    get_template_part('views/components/menu/mega-menu');
                    ?>
                    <div class="flex items-center gap-3 lg:gap-[15px] ml-auto">
                        <?php if (bd_market_is('us')) : // Shop (US site only) ?>
                            <a href="#" class="bd-header-icon max-lg:hidden" aria-label="<?php esc_attr_e('Shop', 'pigment'); ?>">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/build/images/brand/icon-cart.svg'); ?>" alt="" width="24" height="18">
                            </a>
                        <?php endif; ?>
                        <button class="js-mobile-menu-toggle lg:hidden relative block w-11 h-11 z-10" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle Menu', 'pigment'); ?>">
                            <span aria-hidden="true" class="absolute w-6 h-0.5 bg-anthracite left-2.5 top-3.5 group-[.mobile-menu-active]/page-body:top-[21px] group-[.mobile-menu-active]/page-body:rotate-45"></span>
                            <span aria-hidden="true" class="absolute w-6 h-0.5 bg-anthracite left-2.5 top-[21px] group-[.mobile-menu-active]/page-body:hidden"></span>
                            <span aria-hidden="true" class="absolute w-6 h-0.5 bg-anthracite left-2.5 top-[28px] group-[.mobile-menu-active]/page-body:top-[21px] group-[.mobile-menu-active]/page-body:-rotate-45"></span>
                        </button>
                    </div>
                    <?php
                    // Mobile menu
                    get_template_part('views/components/menu/mobile-menu');
                    ?>
                </div>
            </nav>
        </header>
