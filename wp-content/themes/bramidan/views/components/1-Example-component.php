<?php

use App\ThemeHelper;

/**
 * Component: Example Button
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
 * @param array $args['attributes'] The array of attributes.
 * @param string $args['behave'] The button behavior, accepts link|button.
 * @param array $args['link_values'] The array of link values.
 * @param string $args['button_text'] The button text.
 * @param string $args['button_style'] The button button_style, accepts white|white_outline|blue|blue_outlin|link.
 * @return void
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'attributes' => [],
    'behave' => 'link',
    'link_values' => [],
    'button_text' => '',
    'button_style' => 'blue',
]);

// Base classes for the component (used as default styles)
$base_styles = 'inline-flex justify-center items-center gap-x-2 leading-tight text-sm font-medium px-5 py-2.5 bg-blue-700 text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-hidden border border-transparent rounded-lg';

// Variant classes override the base (later wins via cn)
$variant_styles = '';

if ($args['button_style'] == 'white') {
    $variant_styles = 'bg-white text-neutral-700 border border-neutral-300 hover:bg-neutral-300';
}

// Merge base + variant + custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $variant_styles, $args['styles']);

// link button
if (!empty($args['link_values']) && $args['behave'] == 'link') :
    $link_url = $args['link_values']['url'] ?? '';
    $link_title = $args['link_values']['title'];
    $link_target = $args['link_values']['target'] ? $args['link_values']['target'] : '_self';
?>
    <?php if ($link_url) : ?>
        <a class="<?php echo esc_attr($styles); ?>" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" <?php echo !isset($args['attributes']) ?: ThemeHelper::attributeString($args['attributes']); ?>>
            <span><?php echo esc_html($link_title); ?></span>
            <svg width="16" height="12" aria-hidden="true">
                <use href="#icon-arrow-right"></use>
            </svg>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php
// button
if ($args['button_text'] && $args['behave'] == 'button') : ?>
    <button class="<?php echo esc_attr($styles); ?>" <?php echo !isset($args['attributes']) ?: ThemeHelper::attributeString($args['attributes']); ?>>
        <span><?php echo esc_html($args['button_text']); ?></span>
        <svg width="16" height="12" aria-hidden="true">
            <use href="#icon-arrow-right"></use>
        </svg>
    </button>
<?php endif; ?>
