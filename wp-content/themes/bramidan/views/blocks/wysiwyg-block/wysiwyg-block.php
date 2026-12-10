<?php

use App\ThemeHelper;

/**
 * Block: WYSIWYG editor Block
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
 * @param string $args['acf_fc_layout'] The ACF field group layout.
 * @param string $args['block_name'] The block name.
 * @param string $args['background_color'] The background color.
 * @param array $args['block_settings'] The array of block settings.
 * @param string $args['content'] The content.
 */
$args = wp_parse_args($args, [
    'acf_fc_layout' => '',
    'block_name' => '',
    'block_settings' => [
        'block_id' => '',
        'background_color' => 'white',
        'padding' => 'both',
    ],
    'wysiwyg_editor' => '',
]);

$block_settings = ThemeHelper::getBlockSettings(block_id: $args['block_settings']['block_id'], padding_option: $args['block_settings']['padding'], background: $args['block_settings']['background_color']);
?>
<?php if (!empty($args['wysiwyg_editor'])): ?>
    <section <?php echo !empty($block_settings['block_id']) ? 'id="' . esc_attr($block_settings['block_id']) . '"' : ''; ?> <?php echo !empty($args['block_name']) ? 'data-block-name="' . esc_attr($args['block_name']) . '"' : ''; ?> <?php echo !empty($block_settings['theme_name']) ? 'data-block-theme="' . esc_attr($block_settings['theme_name']) . '"' : ''; ?> class="<?php echo esc_attr($block_settings['block_padding'] . ' ' . $block_settings['background_color']); ?>">
        <div class="<?php echo esc_attr($block_settings['container_align'] . ' ' . $block_settings['container_width'] . ' ' . $block_settings['container_padding']); ?>">
            <?php
            get_template_part(slug: 'views/components/common/wysiwyg-editor', args: [
                'content' => $args['wysiwyg_editor'],
                'styles' => $block_settings['text_primary'],
            ]);
            ?>
        </div>
    </section>
<?php endif; ?>
