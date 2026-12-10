<?php

/**
 * Component: Mega menu (desktop, 1024px and up)
 * Content from the "Bramidan mega menu concept" design canvas, styled with the Bramidan design system.
 *
 * Works without JavaScript: panels open on hover and keyboard focus (:hover / :focus-within), and the
 * page below is dimmed by the panel's own shadow. That is what the static Light Refresh page uses
 * (original/bramidanusa-new-original.html has a copy of this markup).
 * In the theme, src/javascripts/global/mega-menu.js adds click/tap to open, Escape to close and aria-expanded.
 * Styles: src/styles/mega-menu.css (plain CSS, class prefix .bdm-, so it can be reused outside Tailwind).
 *
 * Layout follows the Figma design "Bramidan – mega menu concept (prototype)", frame Desktop - Mega menu:
 * link columns on the left, an image card on the right and a yellow strip with the tagline at the bottom.
 * The card photos are in src/images/mega/ (one per menu); replace a file there to change a photo.
 *
 * @param string $args['href'] Link target for all items (default '#'; the static copy uses javascript:void(0)).
 * @param string $args['image_base'] URL of the folder with the card photos (default: the theme's build/images/mega/).
 */
$href = $args['href'] ?? '#';
$image_base = $args['image_base'] ?? (function_exists('get_template_directory_uri') ? get_template_directory_uri() . '/build/images/mega/' : '/wp-content/themes/bramidan/build/images/mega/');
$e = static fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$arrow = '<svg class="bdm-arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
$chevron = '<svg class="bdm-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>';

// Menu content, shared with the mobile menu (views/components/menu/mobile-menu.php)
$menus = require __DIR__ . '/menu-data.php';
?>
<div class="bdm js-mega-menu">
    <ul class="bdm-bar">
        <?php foreach ($menus as $key => $menu) : $panel = 'bdm-panel-' . $key; ?>
            <li class="bdm-item">
                <button type="button" class="bdm-trigger js-mega-trigger" aria-expanded="false" aria-controls="<?php echo $e($panel); ?>">
                    <?php echo $e($menu['label']); ?><?php echo $chevron; ?>
                </button>
                <div class="bdm-panel" id="<?php echo $e($panel); ?>">
                    <div class="bdm-panel__inner">
                        <div class="bdm-cols<?php echo !empty(array_filter(array_column($menu['columns'], 'split'))) ? ' bdm-cols--split' : ''; ?>" style="--bdm-cols: <?php echo count($menu['columns']); ?>">
                            <?php foreach ($menu['columns'] as $col) : ?>
                                <div class="bdm-col<?php echo !empty($col['split']) ? ' bdm-col--split' : ''; ?>">
                                    <p class="bdm-eyebrow"><?php echo $e($col['heading']); ?></p>
                                    <ul class="bdm-links">
                                        <?php foreach ($col['links'] as [$title, $desc]) : ?>
                                            <li><a class="bdm-link" href="<?php echo $e($href); ?>"><b><?php echo $e($title); ?></b><span><?php echo $e($desc); ?></span></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php if (!empty($col['more'])) : ?>
                                        <a class="bdm-more" href="<?php echo $e($href); ?>"><?php echo $e($col['more']); ?><?php echo $arrow; ?></a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($menu['card'])) : $c = $menu['card']; ?>
                            <a class="bdm-card" href="<?php echo $e($href); ?>">
                                <img class="bdm-card__image" src="<?php echo $e($image_base . $c['image']); ?>" alt="<?php echo $e($c['alt']); ?>" width="280" height="190" loading="lazy" decoding="async">
                                <span class="bdm-card__title"><?php echo $e($c['title']); ?></span>
                                <span class="bdm-card__link"><?php echo $e($c['link']); ?><?php echo $arrow; ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="bdm-foot">
                        <p class="bdm-tagline">Never worry about waste again</p>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
