<?php

/**
 * Component: Site logo
 * Uses the logo from Site Settings (ACF option "site_logo"). Without one, the dark variant uses the
 * Bramidan logo with tagline from the theme (src/images/brand/), the light variant plain type.
 *
 * @param array $args['variant'] dark|light – dark for light grounds, light for dark grounds.
 * @param array $args['styles'] Extra classes for the image.
 * @param array $args['file'] Theme logo file in build/images/brand/ (dark variant fallback).
 */

$args = wp_parse_args($args ?? [], [
    'variant' => 'dark',
    'styles' => 'h-9 w-auto',
    'file' => 'bramidan-logo-tagline.svg',
]);

$logo = function_exists('get_field') ? get_field('site_logo', 'option') : null;
$logo_id = is_array($logo) ? ($logo['ID'] ?? 0) : (int) $logo;
$text_class = $args['variant'] === 'light' ? 'text-white' : 'text-anthracite';
?>
<a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center shrink-0" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <?php if ($logo_id) : ?>
        <?php echo wp_get_attachment_image($logo_id, 'medium', false, ['class' => $args['styles'], 'alt' => get_bloginfo('name'), 'loading' => 'eager']); ?>
    <?php elseif ($args['variant'] === 'dark') : ?>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/build/images/brand/' . $args['file']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="782" height="225" class="<?php echo esc_attr($args['styles']); ?>">
    <?php else : ?>
        <span class="text-2xl font-extrabold tracking-[0.04em] uppercase <?php echo esc_attr($text_class); ?>"><?php echo esc_html(get_bloginfo('name')); ?></span>
    <?php endif; ?>
</a>
