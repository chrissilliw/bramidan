<?php

/**
 * Bramidan helpers used by the flexible blocks.
 */

if (!function_exists('bd_video_embed_url')) {
    /**
     * Turns a YouTube or Vimeo page URL into an embed URL that starts playing.
     *
     * @param string $url Video page URL.
     * @return string Embed URL, or an empty string when the URL is not recognised.
     */
    function bd_video_embed_url($url)
    {
        if (empty($url)) {
            return '';
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0';
        }
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
        }
        return '';
    }
}

if (!function_exists('bd_image')) {
    /**
     * Renders an ACF image array (or attachment ID) with WordPress' responsive markup.
     */
    function bd_image($image, $size = 'large', $class = '', $attrs = [])
    {
        $id = is_array($image) ? ($image['ID'] ?? 0) : (int) $image;
        if (!$id) {
            return '';
        }
        return wp_get_attachment_image($id, $size, false, array_merge(['class' => $class], $attrs));
    }
}

if (!function_exists('bd_settings')) {
    /**
     * Block settings (id, padding, background) with safe defaults.
     */
    function bd_settings($args)
    {
        $s = $args['block_settings'] ?? [];
        return \App\ThemeHelper::getBlockSettings(
            block_id: $s['block_id'] ?? '',
            padding_option: $s['padding'] ?? 'both',
            background: $s['background_color'] ?? 'white'
        );
    }
}

if (!function_exists('bd_site_market')) {
    /**
     * Which Bramidan site this install is: 'com' (bramidan.com, default), 'us' (bramidanusa.com),
     * or a country code such as 'dk', 'pl'. Header and footer use it for per-site items.
     *
     * Set it per install in wp-config.php: define('BRAMIDAN_MARKET', 'us');
     * or with the 'bramidan_market' filter. Outside production, ?bd-market=us previews another site.
     */
    function bd_site_market()
    {
        $market = defined('BRAMIDAN_MARKET') ? (string) BRAMIDAN_MARKET : 'com';
        if (wp_get_environment_type() !== 'production' && !empty($_GET['bd-market'])) {
            $market = sanitize_key(wp_unslash($_GET['bd-market']));
        }
        return apply_filters('bramidan_market', strtolower($market));
    }
}

if (!function_exists('bd_market_is')) {
    /**
     * True when this site is one of the given markets, e.g. bd_market_is(['us', 'com']).
     */
    function bd_market_is($markets)
    {
        return in_array(bd_site_market(), (array) $markets, true);
    }
}

/**
 * Bramidan icon, printed inline so it takes the text colour (currentColor).
 * Icons: src/images/brand/icons/{name}.svg, copies of the client's files in src/images/Bramidan Icons/
 * (the "-2" versions). Their own colours are swapped for currentColor; the line weight is set in CSS
 * (.bd-icon in src/styles/custom-components.css), so it stays the same at every size.
 *
 * @param string $name  File name without .svg, e.g. 'download'.
 * @param array  $args  'size' (px, longest side, default 24) and 'class' (extra classes).
 * @return string SVG markup, or '' when the icon is missing.
 */
function bd_icon($name, $args = [])
{
    static $cache = [];
    $args = wp_parse_args($args, ['size' => 24, 'class' => '']);

    if (!isset($cache[$name])) {
        $cache[$name] = '';
        foreach (['build', 'src'] as $dir) {
            $file = get_template_directory() . "/{$dir}/images/brand/icons/" . sanitize_file_name($name) . '.svg';
            if (is_readable($file)) {
                $cache[$name] = (string) file_get_contents($file);
                break;
            }
        }
    }
    $svg = $cache[$name];
    if ($svg === '' || !preg_match('/viewBox="([\d.\s-]+)"/', $svg, $box)) {
        return '';
    }

    // Size from the viewBox, keeping the icon's proportions
    $parts = array_map('floatval', preg_split('/\s+/', trim($box[1])));
    $w = $parts[2] ?? 1;
    $h = $parts[3] ?? 1;
    $scale = (int) $args['size'] / max($w, $h);
    $width = round($w * $scale, 2);
    $height = round($h * $scale, 2);

    // Their colours (greys and the white play icon) become currentColor; the <style> block is dropped
    // and its line settings go on the root, where the lines inherit them.
    $svg = preg_replace('/<\?xml[^>]*\?>\s*/', '', $svg);
    $svg = preg_replace('/<defs>\s*<style>.*?<\/style>\s*<\/defs>\s*/s', '', $svg);
    $svg = preg_replace('/#(283138|2e343a|23313d|1e1e1c|22303d|fff|ffffff)\b/i', 'currentColor', $svg);
    $svg = preg_replace('/<svg\b[^>]*>/', sprintf(
        '<svg class="bd-icon %s" xmlns="http://www.w3.org/2000/svg" viewBox="%s" width="%s" height="%s" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">',
        esc_attr($args['class']),
        esc_attr($box[1]),
        $width,
        $height
    ), $svg, 1);

    return trim($svg);
}
