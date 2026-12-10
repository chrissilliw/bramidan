<?php

/**
 * Design switch: serves the static pages for the tabs in views/components/design-switch.php:
 *   /?bd-original=1    Original     – copy of the client's start page (original/bramidanusa-home.html)
 *   /?bd-original=new  New Original – the copy with the Experimental hero and the design system's
 *                                     headings and spacing (original/bramidanusa-new-original.html)
 *
 * Served through WordPress rather than as a direct file URL so it works whatever the local server's
 * rules for static files are, and so WordPress can't redirect a missing file to the start page.
 * Same visibility rule as the design panel: local/staging, or logged-in editors in production.
 */
add_action('template_redirect', function () {
    if (!isset($_GET['bd-original'])) {
        return;
    }
    if (wp_get_environment_type() === 'production' && !current_user_can('edit_posts')) {
        return;
    }

    $name = $_GET['bd-original'] === 'new' ? 'bramidanusa-new-original.html' : 'bramidanusa-home.html';
    $file = get_template_directory() . '/original/' . $name;
    nocache_headers();
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');

    if (!is_readable($file)) {
        status_header(404);
        echo '<!doctype html><meta charset="utf-8"><p style="font:16px system-ui;padding:40px">The copy of the original start page is missing: add it as <code>wp-content/themes/bramidan/original/' . esc_html($name) . '</code>.</p>';
        exit;
    }

    status_header(200);
    // Language preview (Design panel → Language): Light Refresh in Polish
    if ($_GET['bd-original'] === 'new' && function_exists('bd_preview_lang') && bd_preview_lang() === 'pl') {
        echo bd_light_refresh_translate(file_get_contents($file)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- our own static page; swapped text is escaped
        exit;
    }
    readfile($file);
    exit;
}, 0);

// Design panel option for the Light Refresh top bar: the location dropdown (Group · GLOBAL) in two designs.
// Only the Light Refresh page has this dropdown (data-bd-section="top-location"); the panel shows the
// option only while Light Refresh is chosen (src/styles/custom-components.css).
add_action('template_redirect', function () {
    if (!function_exists('bd_panel_section') || !is_front_page()) {
        return;
    }
    bd_panel_section('top-location', __('Location dropdown (Group · GLOBAL)', 'pigment'), [
        [
            'key' => 'design',
            'label' => __('Design', 'pigment'),
            'default' => 'flags',
            'choices' => [
                'flags' => __('Flags with country codes', 'pigment'),
                'grouped' => __('Grouped by region, with languages', 'pigment'),
            ],
            'mode' => 'variant',
            'target' => '[data-variant]',
        ],
    ]);
});
