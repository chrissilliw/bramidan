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
