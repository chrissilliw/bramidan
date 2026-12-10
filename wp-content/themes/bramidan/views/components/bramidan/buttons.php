<?php

/**
 * Component: Buttons (row of ACF buttons)
 *
 * @param array $args['buttons'] Repeater rows with link + button_style.
 * @param string $args['styles'] Extra wrapper classes.
 */
if (empty($args['buttons'])) {
    return;
}
?>
<div class="<?php echo esc_attr(cn('flex flex-wrap gap-3', $args['styles'] ?? '')); ?>">
    <?php foreach ($args['buttons'] as $button) {
        get_template_part(slug: 'views/components/common/button', args: [
            'link_values' => $button['link'] ?? [],
            'button_style' => $button['button_style'] ?? 'primary',
        ]);
    } ?>
</div>
