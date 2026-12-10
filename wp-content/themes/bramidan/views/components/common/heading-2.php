<?php

use App\ThemeHelper;

/**
 * Component: Heading 2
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
 * @param array $args['styles'] The array of styles (css classes).
 * @param string $args['content'] The heading text.
 * @return void
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'attributes' => [],
    'content' => '',
]);

// Base classes for the component (used as default styles)
$base_styles = 'text-3xl md:text-4xl font-extrabold mb-4 leading-tight tracking-tight text-neutral-800';

// Merge base styles with custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $args['styles']);
?>

<h2 class="<?php echo esc_attr($styles); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>><?php echo wp_kses_post($args['content']); ?></h2>
