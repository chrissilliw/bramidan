<?php

/**
 * Language preview: show the start page and the menus in Polish, to compare how longer languages fit the layout
 * (client feedback: "some languages are longer than others", e.g. "BRA-IN - Monitoruj, analizuj i oszczędzaj koszty").
 *
 * Preview only, never in production. Chosen in the Design panel (Language), which stores it in the bd_lang cookie
 * and reloads; ?bd-lang=pl also works. Not a translation setup: the real Polish site would use the theme's
 * translation files on its own install.
 *
 * - Menus: views/components/menu/menu-data-pl.php replaces menu-data.php.
 * - Theme strings ('pigment' text domain): swapped from languages/pl-preview.php, so only the strings listed there
 *   change; everything else, like the Design panel itself, stays English.
 */

if (!function_exists('bd_preview_lang')) {
    /**
     * Current preview language: 'en' (default) or 'pl'.
     */
    function bd_preview_lang()
    {
        static $lang = null;
        if ($lang !== null) {
            return $lang;
        }
        $lang = 'en';
        if (wp_get_environment_type() === 'production') {
            return $lang;
        }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only preview switch
        $requested = isset($_GET['bd-lang']) ? sanitize_key(wp_unslash($_GET['bd-lang'])) : sanitize_key(wp_unslash($_COOKIE['bd_lang'] ?? ''));
        if (in_array($requested, ['en', 'pl'], true)) {
            $lang = $requested;
        }
        return $lang;
    }
}

add_filter('gettext', function ($translation, $text, $domain) {
    if ($domain !== 'pigment' || bd_preview_lang() !== 'pl') {
        return $translation;
    }
    static $strings = null;
    if ($strings === null) {
        $strings = require get_template_directory() . '/languages/pl-preview.php';
    }
    return $strings[$text] ?? $translation;
}, 10, 3);

add_filter('language_attributes', function ($output) {
    return bd_preview_lang() === 'pl' ? preg_replace('/lang="[^"]*"/', 'lang="pl-PL"', $output) : $output;
});

// The switch in the Design panel. Mode "reload": the choice is saved in a cookie and the page reloads,
// because the text is swapped on the server. The default is the current language, so the panel shows it.
add_action('template_redirect', function () {
    if (!function_exists('bd_panel_section') || wp_get_environment_type() === 'production') {
        return;
    }
    bd_panel_section('language', __('Language (text length preview)', 'pigment'), [
        [
            'key' => 'lang',
            'label' => __('Light Refresh and Experimental: menus, top bar and start page text', 'pigment'),
            'default' => bd_preview_lang(),
            'choices' => ['en' => __('English', 'pigment'), 'pl' => __('Polish', 'pigment')],
            'mode' => 'reload',
            'cookie' => 'bd_lang',
            'reset' => 'en',
        ],
    ]);
});

if (!function_exists('bd_lang_key')) {
    /**
     * Lookup key for a text: entities decoded, whitespace collapsed, ’ as ', lower case.
     */
    function bd_lang_key($text)
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace(["\u{00A0}", '’'], [' ', "'"], $text);
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $text)));
    }
}

if (!function_exists('bd_light_refresh_pl_map')) {
    /**
     * English → Polish for Light Refresh: the theme strings, the menus (menu-data.php and menu-data-pl.php
     * side by side) and the Light Refresh texts. Later sources win; an exact-case key wins over another case.
     */
    function bd_light_refresh_pl_map()
    {
        $dir = get_template_directory();
        $pairs = [];
        $add = function ($en, $pl) use (&$pairs) {
            if (is_string($en) && is_string($pl) && $en !== '') {
                $pairs[$en] = $pl;
            }
        };

        $bd_menu_english = true; // read by menu-data.php: return the English menus
        $en_menus = require $dir . '/views/components/menu/menu-data.php';
        $pl_menus = require $dir . '/views/components/menu/menu-data-pl.php';
        foreach ($en_menus as $id => $menu) {
            $pl = $pl_menus[$id] ?? [];
            $add($menu['label'] ?? null, $pl['label'] ?? null);
            $add($menu['mobile_more'] ?? null, $pl['mobile_more'] ?? null);
            foreach (['alt', 'title', 'link'] as $field) {
                $add($menu['card'][$field] ?? null, $pl['card'][$field] ?? null);
            }
            foreach ($menu['columns'] ?? [] as $c => $column) {
                $pl_column = $pl['columns'][$c] ?? [];
                $add($column['heading'] ?? null, $pl_column['heading'] ?? null);
                $add($column['more'] ?? null, $pl_column['more'] ?? null);
                foreach ($column['links'] ?? [] as $l => $link) {
                    $add($link[0] ?? null, $pl_column['links'][$l][0] ?? null);
                    $add($link[1] ?? null, $pl_column['links'][$l][1] ?? null);
                }
            }
        }
        foreach (require $dir . '/languages/pl-preview.php' as $en => $pl) {
            $add($en, $pl);
        }
        foreach (require $dir . '/languages/pl-light-refresh.php' as $en => $pl) {
            $add($en, $pl);
        }

        $map = ['exact' => [], 'any' => []];
        foreach ($pairs as $en => $pl) {
            $collapsed = trim(preg_replace('/\s+/u', ' ', str_replace('’', "'", $en)));
            $map['exact'][$collapsed] = $pl;
            $map['any'][bd_lang_key($en)] = $pl;
        }
        return $map;
    }
}

if (!function_exists('bd_light_refresh_translate')) {
    /**
     * Swap the visible text of the Light Refresh page (text between tags, and placeholders) for Polish.
     * Scripts and styles are left alone; text with no Polish stays as it is (names, addresses, emails).
     */
    function bd_light_refresh_translate($html)
    {
        $map = bd_light_refresh_pl_map();
        $lookup = function ($raw) use ($map) {
            $decoded = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $collapsed = trim(preg_replace('/\s+/u', ' ', str_replace(["\u{00A0}", '’'], [' ', "'"], $decoded)));
            if ($collapsed === '') {
                return null;
            }
            return $map['exact'][$collapsed] ?? $map['any'][mb_strtolower($collapsed)] ?? null;
        };

        $html = preg_replace_callback('/(<(script|style)\b.*?<\/\2>)|>([^<]+)</si', function ($m) use ($lookup) {
            if (!empty($m[1])) {
                return $m[0];
            }
            $pl = $lookup($m[3]);
            if ($pl === null) {
                return $m[0];
            }
            preg_match('/^(?:\s|&nbsp;)*/u', $m[3], $lead);
            preg_match('/(?:\s|&nbsp;)*$/u', $m[3], $trail);
            return '>' . $lead[0] . esc_html($pl) . $trail[0] . '<';
        }, $html);

        $html = preg_replace_callback('/\splaceholder="([^"]*)"/', function ($m) use ($lookup) {
            $pl = $lookup($m[1]);
            return $pl === null ? $m[0] : ' placeholder="' . esc_attr($pl) . '"';
        }, $html);

        return preg_replace('/<html([^>]*)\slang="[^"]*"/', '<html$1 lang="pl-PL"', $html, 1);
    }
}
