<?php

/**
 * Component: Product tab pager (mobile only). Links to the previous and next tab.
 * Figma: Pager 217:8841 and siblings.
 *
 * @param string $args['prev'] / $args['next'] Tab key (overview, operate, safety, specifications).
 * @param string $args['prev_label'] / $args['next_label'] Link text.
 */

$link = 'inline-flex items-center gap-1.5 min-h-11 text-[15px] font-bold text-ink no-underline cursor-pointer hover:underline js-tab-goto';
$arrow = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.33 8h9.34M8.67 4l4 4-4 4"/></svg>';
?>
<nav class="lg:hidden flex items-center justify-between px-5 pb-9" aria-label="<?php esc_attr_e('Product tabs', 'pigment'); ?>">
    <?php if (!empty($args['prev'])) : ?>
        <a href="#product-tab-<?php echo esc_attr($args['prev']); ?>" class="<?php echo esc_attr($link); ?> [&>svg]:rotate-180" data-tab="product-tab-<?php echo esc_attr($args['prev']); ?>">
            <?php echo $arrow; ?><?php echo esc_html($args['prev_label']); ?>
        </a>
    <?php else : ?>
        <span></span>
    <?php endif; ?>
    <?php if (!empty($args['next'])) : ?>
        <a href="#product-tab-<?php echo esc_attr($args['next']); ?>" class="<?php echo esc_attr($link); ?>" data-tab="product-tab-<?php echo esc_attr($args['next']); ?>">
            <?php echo esc_html($args['next_label']); ?><?php echo $arrow; ?>
        </a>
    <?php endif; ?>
</nav>
