<?php

use App\ThemeHelper;
use TailwindMerge\TailwindMerge;

/**
 * Component: Heading 1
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
 * @param string $args['styles'] Custom css classes to override the base styles.
 * @param string $args['content'] The heading text.
 * @return void
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'content' => '',
]);

// Base classes for the component (used as default styles)
$base_styles = 'text-4xl md:text-5xl xl:text-6xl font-extrabold mb-6 leading-[1.2] md:leading-[1.2] xl:leading-[1.2] tracking-tight text-gray-900';


// Merge base styles with custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $args['styles']);
?>


<h1 class="<?php echo esc_attr($styles); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>><?php echo wp_kses_post($args['content']); ?></h1>
