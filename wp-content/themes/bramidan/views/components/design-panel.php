<?php

/**
 * Component: Design panel
 * Lists the design options that each section registered with bd_panel_section().
 * Shown on local and staging sites; in production only for logged-in editors.
 * Choices are saved in the browser only. Logic: src/javascripts/global/design-panel.js
 */
if (wp_get_environment_type() === 'production' && !current_user_can('edit_posts')) {
    return;
}
$sections = bd_panel_sections();
if (!$sections) {
    return;
}
$config = [];
?>
<button type="button" class="bd-panel-toggle js-design-panel-toggle" aria-expanded="false" aria-controls="bd-design-panel">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"></path></svg>
    <?php esc_html_e('Design', 'pigment'); ?>
</button>

<div id="bd-design-panel" class="bd-panel js-design-panel" hidden>
    <div class="flex items-center justify-between">
        <p class="m-0 text-base font-bold"><?php esc_html_e('Design options', 'pigment'); ?></p>
        <button type="button" class="js-design-panel-reset bg-transparent border-0 underline cursor-pointer text-ink-muted min-h-8"><?php esc_html_e('Reset all', 'pigment'); ?></button>
    </div>

    <?php foreach ($sections as $section) : ?>
        <details class="bd-panel-section group/section" data-panel-section="<?php echo esc_attr($section['id']); ?>">
            <summary>
                <span><?php echo esc_html($section['label']); ?></span>
                <svg class="shrink-0 transition-transform duration-200 group-open/section:rotate-180" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
            </summary>
            <div class="flex flex-col gap-4 pt-3">
                <?php foreach ($section['options'] as $opt) :
                    $name = $section['id'] . '__' . $opt['key'];
                    $config[$section['id']][$opt['key']] = [
                        'default' => (string) $opt['default'],
                        'mode' => $opt['mode'] ?? 'attr',
                        'target' => $opt['target'] ?? '',
                        'show' => array_map('strval', $opt['show'] ?? []),
                        'classes' => $opt['classes'] ?? [],
                        'depends' => $opt['depends'] ?? null,
                        'cookie' => $opt['cookie'] ?? '',
                        'reset' => isset($opt['reset']) ? (string) $opt['reset'] : null,
                    ];
                ?>
                    <fieldset data-panel-option="<?php echo esc_attr($name); ?>">
                        <legend><?php echo esc_html($opt['label']); ?></legend>
                        <?php foreach ($opt['choices'] as $value => $label) : ?>
                            <label>
                                <input type="radio" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>" <?php checked((string) $value, (string) $opt['default']); ?>>
                                <?php if (!empty($opt['swatches'][$value])) : ?>
                                    <span class="bd-swatch" style="<?php echo esc_attr($opt['swatches'][$value]); ?>" aria-hidden="true"></span>
                                <?php endif; ?>
                                <?php echo esc_html($label); ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endforeach; ?>
            </div>
        </details>
    <?php endforeach; ?>

    <p class="m-0 text-xs text-ink-muted"><?php esc_html_e('Your choices are saved in this browser only.', 'pigment'); ?></p>
    <script type="application/json" class="js-design-panel-config"><?php echo wp_json_encode($config); ?></script>
</div>
