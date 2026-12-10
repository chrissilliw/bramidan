<?php

use App\ThemeHelper;

/**
 * Block: CTA image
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
 * @param array $args['block_settings'] The array of block settings.
 * @param string $args['heading'] The heading text.
 * @param string $args['text'] The text.
 * @param array $args['buttons'] The array of buttons.
 */
$args = wp_parse_args($args, [
    'acf_fc_layout' => '',
    'block_name' => '',
    'block_settings' => [
        'block_id' => '',
        'background_color' => 'white',
        'padding' => 'both',
    ],
    'heading' => '',
    'text' => '',
    'image' => [],
    'image_position' => 'left',
    'buttons' => [],
]);

$block_settings = ThemeHelper::getBlockSettings(block_id: $args['block_settings']['block_id'], padding_option: $args['block_settings']['padding'], background: $args['block_settings']['background_color']);
?>
<?php if (!empty($args['heading']) || !empty($args['text']) || !empty($args['image']['ID']) || !empty($args['buttons'])): ?>
    <section <?php echo !empty($block_settings['block_id']) ? 'id="' . esc_attr($block_settings['block_id']) . '"' : ''; ?> <?php echo !empty($args['block_name']) ? 'data-block-name="' . esc_attr($args['block_name']) . '"' : ''; ?> <?php echo !empty($block_settings['theme_name']) ? 'data-block-theme="' . esc_attr($block_settings['theme_name']) . '"' : ''; ?> class="<?php echo esc_attr($block_settings['block_padding'] . ' ' . $block_settings['background_color']); ?>">
        <div class="<?php echo esc_attr($block_settings['container_align'] . ' ' . $block_settings['container_width'] . ' ' . $block_settings['container_padding']); ?> gap-8 items-center xl:gap-16 md:grid md:grid-cols-2">
            <?php if (!empty($args['image']['ID'])): ?>
                <div class="<?php echo esc_attr($args['image_position'] == 'right' ? 'md:order-2' : ''); ?>">
                    <?php echo wp_get_attachment_image($args['image']['ID'], 'cta-image', false, ['loading' => 'lazy', 'class' => '', 'alt' => ThemeHelper::getImageAltText($args['image']['ID'])]); ?>
                </div>
            <?php endif; ?>
            <div class="mt-6 md:mt-0 <?php echo esc_attr($args['image_position'] == 'right' ? 'md:order-1' : ''); ?>">
                <?php
                if (!empty($args['heading'])) {
                    get_template_part(slug: 'views/components/common/heading-2', args: [
                        'content' => $args['heading'],
                        'styles' => $block_settings['text_primary'],
                    ]);
                }
                if (!empty($args['text'])) {
                    get_template_part(slug: 'views/components/common/preamble', args: [
                        'content' => $args['text'],
                        'styles' => $block_settings['text_secondary'],
                    ]);
                }
                ?>
                <?php if (!empty($args['buttons'])): ?>
                    <div class="flex flex-wrap gap-4">
                        <?php foreach ($args['buttons'] as $button) {
                            get_template_part(slug: 'views/components/common/button', args: [
                                'link_values' => $button['link'],
                                'button_style' => $button['button_style'],
                            ]);
                        } ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
