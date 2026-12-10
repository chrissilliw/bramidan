<?php

use App\ThemeHelper;

/**
 * Component: Heading
 * Checks if the $args array is empty.
 * If either condition is true, the function returns early.
 *
 * @param array $args The array of arguments.
 * @return void
 */
if (empty($args)) {
    return;
}

/**
 * Parse the $args array, merge it with the default values, and assign it to $args.
 *
 * @param array $args The array of arguments.
 * @param array $args['styles'] The array of styles (css classes).
 * @param string $args['content'] The heading text.
 * @param string $args['heading_level'] The heading level, accepts h3|h4.
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'attributes' => [],
    'content' => '',
    'heading_level' => 'h3',
    'heading_size' => 'h3',
]);

switch ($args['heading_level']) {
    case 'h1':
        $heading_tag = 'h1';
        break;
    case 'h2':
        $heading_tag = 'h2';
        break;
    case 'h3':
        $heading_tag = 'h3';
        break;
    case 'h4':
        $heading_tag = 'h4';
        break;
    case 'h5':
        $heading_tag = 'h5';
        break;
    case 'h6':
        $heading_tag = 'h6';
        break;
    default:
        $heading_tag = 'h3';
}


// Base font size varies by heading_size
$font_size = 'text-3xl';

switch ($args['heading_size']) {
    case 'h1':
        $font_size = 'text-4xl md:text-5xl xl:text-6xl';
        break;
    case 'h2':
        $font_size = 'text-3xl md:text-4xl';
        break;
    case 'h3':
        $font_size = 'text-3xl';
        break;
    case 'h4':
        $font_size = 'text-2xl';
        break;
    case 'h5':
        $font_size = 'text-xl';
        break;
    case 'h6':
        $font_size = 'text-lg';
        break;
    default:
        $heading_tag = 'h3';
}

// Base classes for the component (used as default styles)
$base_styles = "$font_size font-extrabold mb-4 leading-tight tracking-tight text-neutral-800";

// Merge base styles with custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $args['styles']);
?>

<?php if ($args['content']) {
    echo '<' . $heading_tag . ' class="' . esc_attr($styles) . '" ' . (isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : '') . '>' . wp_kses_post($args['content']) . '</' . $heading_tag . '>';
} ?>
