<?php

/**
 * Design panel registry.
 *
 * Each section registers its own design options before it renders:
 *
 *   bd_panel_section('hero', 'Hero', [
 *       [
 *           'key'     => 'ctas',                     // unique within the section
 *           'label'   => 'Number of buttons',
 *           'default' => '1',
 *           'choices' => ['1' => 'One button', '2' => 'Two buttons'],
 *           'target'  => '[data-bd-button="2"]',    // CSS selector inside the section
 *           'mode'    => 'show',                     // show | class | attr | variant
 *           'show'    => ['2'],                      // mode show: values that show the target
 *           'classes' => [],                         // mode class: value => classes to add
 *           'depends' => ['key' => 'ctas', 'values' => ['2']], // optional: only show this option when…
 *       ],
 *   ]);
 *
 * and puts bd_panel_attrs('hero') on its root element. The panel in the footer
 * lists every registered section; src/javascripts/global/design-panel.js applies the choices.
 * Mode "variant" shows the target whose data-variant equals the value and hides the others (whole-layout switches).
 * Mode "attr" sets data-opt-<key>="<value>" on the target, for styling with Tailwind data-* variants
 * (use keys without underscores for attr options: Tailwind reads _ as a space in data-[...] variants).
 */

if (!function_exists('bd_panel_section')) {
    function bd_panel_section($id, $label, $options)
    {
        $GLOBALS['bd_panel_sections'][$id] = ['id' => $id, 'label' => $label, 'options' => $options];
    }
}

if (!function_exists('bd_panel_attrs')) {
    function bd_panel_attrs($id)
    {
        return 'data-bd-section="' . esc_attr($id) . '"';
    }
}

if (!function_exists('bd_panel_sections')) {
    function bd_panel_sections()
    {
        return $GLOBALS['bd_panel_sections'] ?? [];
    }
}

if (!function_exists('bd_panel_button_styles')) {
    /**
     * Shared choices for button hierarchy options.
     */
    function bd_panel_button_styles()
    {
        return [
            'choices' => [
                'primary' => __('Orange (primary)', 'pigment'),
                'dark' => __('Dark blue', 'pigment'),
                'secondary' => __('Transparent with border', 'pigment'),
                'tertiary' => __('Text with arrow, no border', 'pigment'),
            ],
            'classes' => [
                'primary' => 'bd-btn--primary px-7',
                'dark' => 'bd-btn--dark px-7',
                'secondary' => 'bd-btn--secondary px-7',
                'tertiary' => 'bd-btn--tertiary',
            ],
            'swatches' => [
                'primary' => 'background:#f09f1a',
                'dark' => 'background:#28313c',
                'secondary' => 'background:#fff;border:1.5px solid #28313c',
                'tertiary' => 'background:#fff',
            ],
        ];
    }
}
