<?php

use App\ThemeHelper;

/**
 * Component: Preamble
 * Checks if the $args array is empty.
 * If either condition is true, the function returns early.
 *
 * @param array $args The array of arguments.
 * @return void
 */
if (empty($args['content'])) {
    return;
}

/**
 * Parse the $args array, merge it with the default values, and assign it to $args.
 *
 * @param array $args The array of arguments.
 *  @param array $args['styles'] The array of styles (css classes).
 * @param string $args['content'] The preamble text.
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'attributes' => [],
    'content' => '',
    'size' => 'medium',
]);

// Base font size varies by size
$font_size = 'md:text-lg';

if ($args['size'] == 'small') {
    $font_size = 'text-base';
} elseif ($args['size'] == 'medium') {
    $font_size = 'text-lg';
} elseif ($args['size'] == 'large') {
    $font_size = 'text-2xl';
}

// Base classes for the component (used as default styles)
$base_styles = "$font_size font-light mb-6 text-neutral-700";

// Merge base styles with custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $args['styles']);
?>


<p class="<?php echo esc_attr($styles); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>><?php echo wp_kses_post($args['content']); ?></p>
