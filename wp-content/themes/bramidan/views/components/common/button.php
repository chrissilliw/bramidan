<?php

use App\ThemeHelper;

/**
 * Component: Button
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
 * @param string $args['behave'] The button behavior, accepts link|button.
 * @param array $args['link_values'] The array of link values.
 * @param string $args['button_text'] The button text.
 * @param string $args['button_style'] The button color, accepts white|blue.
 * @param string $args['icon'] The icon name.
 * @param array $args['icon_styles'] The array of icon styles (css classes).
 * @param bool $args['icon_only'] Whether to show only the icon.
 * @return void
 */
$args = wp_parse_args($args, [
    'styles' => '',
    'attributes' => [],
    'behave' => 'link',
    'link_values' => [],
    'button_text' => '',
    'button_style' => 'blue',
    'icon_only' => false,
    'icon' => '',
    'icon_styles' => '',
    'icon_position' => 'right',
]);

// Bramidan button hierarchy (design system: components/Button)
if (in_array($args['button_style'], ['primary', 'secondary', 'tertiary'], true)) {
    $bd_classes = cn('bd-btn bd-btn--' . $args['button_style'], $args['styles']);
    // Arrow only on the tertiary (text) button; filled and bordered buttons have none
    $bd_arrow = $args['button_style'] === 'tertiary';
    $bd_svg = $bd_arrow ? '<svg class="bd-btn__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>' : '';
    if (!empty($args['link_values']['url']) && $args['behave'] === 'link') {
        printf(
            '<a class="%1$s" href="%2$s" target="%3$s"%4$s>%5$s%6$s</a>',
            esc_attr($bd_classes),
            esc_url($args['link_values']['url']),
            esc_attr($args['link_values']['target'] ?: '_self'),
            !empty($args['attributes']) ? ' ' . ThemeHelper::attributeString($args['attributes']) : '',
            esc_html($args['link_values']['title'] ?? ''),
            $bd_svg
        );
    } elseif ($args['button_text'] && $args['behave'] === 'button') {
        printf('<button class="%1$s" type="button">%2$s%3$s</button>', esc_attr($bd_classes), esc_html($args['button_text']), $bd_svg);
    }
    return;
}

// Base classes for the component (used as default styles)
$base_styles = 'inline-flex leading-tight text-base font-medium px-5 py-[0.8rem] bg-blue-800 text-white hover:bg-blue-900 focus:ring-4 focus:ring-blue-300 focus:outline-hidden border-2 border-transparent rounded-lg';

// Variant classes override the base (later wins via cn)
$variant_styles = '';

if ($args['button_style'] == 'white') {
    $variant_styles = 'bg-white text-neutral-700 border-2 border-neutral-300 hover:bg-neutral-300';
} elseif ($args['button_style'] == 'white_outline') {
    $variant_styles = 'bg-transparent text-white border-2 border-white hover:bg-white hover:text-black';
} elseif ($args['button_style'] == 'blue') {
    $variant_styles = 'bg-blue-800 text-white border-2 border-blue-800 hover:bg-blue-900';
} elseif ($args['button_style'] == 'blue_outline') {
    $variant_styles = 'bg-transparent text-blue-800 border-2 border-blue-800 hover:bg-blue-800 hover:text-white';
} elseif ($args['button_style'] == 'red') {
    $variant_styles = 'bg-red-800 text-white border-2 border-red-800 hover:bg-red-900';
} elseif ($args['button_style'] == 'red_outline') {
    $variant_styles = 'bg-transparent text-red-800 border-2 border-red-800 hover:bg-red-800 hover:text-white';
} elseif ($args['button_style'] == 'link') {
    $variant_styles = 'bg-transparent text-blue-800 px-0 py-0 hover:bg-transparent hover:text-blue-900';
}

// Icon adds spacing to the button and sizing to the icon
$icon_base_styles = '';

if (isset($args['icon']) && $args['icon']) {
    $base_styles = cn($base_styles, 'items-center gap-2');
    $icon_base_styles = 'w-5 h-5';
}

if ($args['icon_position'] == 'left') {
    $base_styles = cn($base_styles, 'flex-row-reverse');
}

// Merge base + variant + custom styles, resolving Tailwind conflicts
$styles = cn($base_styles, $variant_styles, $args['styles']);
$icon_styles = cn($icon_base_styles, $args['icon_styles']);

// link button
if (!empty($args['link_values']) && $args['behave'] == 'link') :
    $link_url = $args['link_values']['url'] ?? '';
    $link_title = $args['link_values']['title'];
    $link_target = isset($args['link_values']['target']) ? $args['link_values']['target'] : '_self';
?>
    <?php if ($link_url) : ?>
        <a class="<?php echo esc_attr($styles); ?>" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>>
            <?php if (!$args['icon_only']) : ?>
                <?php echo esc_html($link_title); ?>
            <?php endif; ?>
            <?php if ($args['icon']) : ?>
                <svg class="<?php echo esc_attr($icon_styles); ?>" aria-hidden="true">
                    <use href="#<?php echo esc_attr($args['icon']); ?>"></use>
                </svg>
            <?php endif; ?>
        </a>
    <?php endif; ?>
<?php endif; ?>

<?php
// button
if ($args['button_text'] && $args['behave'] == 'button') : ?>
    <button class="<?php echo esc_attr($styles); ?>" <?php echo isset($args['attributes']) ? ThemeHelper::attributeString($args['attributes']) : ''; ?>>
        <?php if (!$args['icon_only']) : ?>
            <?php echo esc_html($args['button_text']); ?>
        <?php endif; ?>
        <?php if ($args['icon']) : ?>
            <svg class="<?php echo esc_attr($icon_styles); ?>" aria-hidden="true">
                <use href="#<?php echo esc_attr($args['icon']); ?>"></use>
            </svg>
        <?php endif; ?>
    </button>
<?php endif; ?>
